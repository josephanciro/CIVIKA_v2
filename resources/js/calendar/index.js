document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.calendar-page');
    if (!page) return;
    const STORAGE_KEY = 'projectManagerCalendarEvents';
    const validTypes = ['meeting', 'deadline', 'site', 'other'];
    const formatDate = date => [date.getFullYear(), String(date.getMonth()+1).padStart(2,'0'), String(date.getDate()).padStart(2,'0')].join('-');
    const parseDate = value => { const [y,m,d] = value.split('-').map(Number); return new Date(y,m-1,d); };
    const longDate = value => parseDate(value).toLocaleDateString('en-US',{weekday:'long',month:'long',day:'numeric',year:'numeric'});
    const typeLabel = type => ({meeting:'Meeting',deadline:'Deadline',site:'Site Visit',other:'Other'}[type] || 'Other');
    const formatTime = value => { if (!value) return 'Time not set'; const [h,m] = value.split(':').map(Number); const d = new Date(); d.setHours(h,m,0,0); return d.toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit'}); };
    let events = [];
    try {
        const parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        if (Array.isArray(parsed)) events = parsed.filter(e => e && typeof e.id === 'string' && typeof e.title === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(e.date) && validTypes.includes(e.type));
    } catch { events = []; }
    const now = new Date();
    let year = now.getFullYear(), month = now.getMonth(), selectedDate = formatDate(now);
    const el = id => document.getElementById(id);
    const grid = el('calendarGrid'), modal = el('eventModal'), form = el('eventForm');
    const save = () => { try { localStorage.setItem(STORAGE_KEY, JSON.stringify(events)); } catch { alert('Could not save events in browser storage.'); } };
    const eventsOn = date => events.filter(e => e.date === date).sort((a,b)=>(a.time||'99:99').localeCompare(b.time||'99:99'));
    const sorted = () => [...events].sort((a,b)=>(a.date+' '+(a.time||'99:99')).localeCompare(b.date+' '+(b.time||'99:99')));
    const empty = (icon,message) => { const box=document.createElement('div'); box.className='calendar-empty-state'; const i=document.createElement('i'); i.className=icon; const p=document.createElement('p'); p.textContent=message; box.append(i,p); return box; };
    function renderCalendar() {
        const first = new Date(year,month,1), last = new Date(year,month+1,0);
        el('monthTitle').textContent = first.toLocaleDateString('en-US',{month:'long',year:'numeric'});
        grid.replaceChildren();
        const cells = Math.ceil((first.getDay()+last.getDate())/7)*7;
        for(let i=0;i<cells;i++){
            const date = new Date(year,month,i-first.getDay()+1), key=formatDate(date), dayEvents=eventsOn(key);
            const button=document.createElement('button'); button.type='button'; button.className='calendar-day';
            if(date.getMonth()!==month) button.classList.add('other-month');
            if(key===formatDate(new Date())) button.classList.add('today');
            if(key===selectedDate) button.classList.add('selected');
            button.setAttribute('aria-label', longDate(key)+', '+dayEvents.length+' events');
            const number=document.createElement('span'); number.className='day-number'; number.textContent=date.getDate();
            const markers=document.createElement('span'); markers.className='event-markers';
            dayEvents.slice(0,4).forEach(e=>{const dot=document.createElement('span');dot.className='event-dot '+e.type;dot.setAttribute('aria-hidden','true');markers.append(dot);});
            button.append(number,markers); button.addEventListener('click',()=>{selectedDate=key;year=date.getFullYear();month=date.getMonth();renderAll();}); grid.append(button);
        }
    }
    function renderSelected() {
        el('selectedDateLabel').textContent=longDate(selectedDate);
        const list=el('selectedDateEvents'); list.replaceChildren();
        const matches=eventsOn(selectedDate);
        if(!matches.length){list.append(empty('fa-regular fa-calendar','No events scheduled for this date.'));return;}
        matches.forEach(e=>{
            const item=document.createElement('article');item.className='calendar-event-item';
            const stripe=document.createElement('span');stripe.className='calendar-event-stripe '+e.type;
            const details=document.createElement('div');details.className='calendar-event-details';
            const title=document.createElement('p');title.className='calendar-event-title';title.textContent=e.title;
            const meta=document.createElement('p');meta.className='calendar-event-meta';meta.textContent=formatTime(e.time)+' · '+typeLabel(e.type);
            details.append(title,meta);
            if(e.description){const desc=document.createElement('p');desc.className='calendar-event-meta';desc.style.marginTop='5px';desc.textContent=e.description;details.append(desc);}
            const del=document.createElement('button');del.type='button';del.className='calendar-delete-event';del.title='Delete event';del.setAttribute('aria-label','Delete '+e.title);del.innerHTML='<i class="fa-regular fa-trash-can"></i>';
            del.addEventListener('click',()=>{if(!confirm('Delete "'+e.title+'"?'))return;events=events.filter(x=>x.id!==e.id);save();renderAll();});
            item.append(stripe,details,del);list.append(item);
        });
    }
    function renderUpcoming() {
        const container=el('upcomingEvents');container.replaceChildren();
        const upcoming=sorted().filter(e=>e.date>=formatDate(new Date())).slice(0,5);
        if(!upcoming.length){container.append(empty('fa-regular fa-calendar-check','No upcoming events yet.'));return;}
        upcoming.forEach(e=>{
            const date=parseDate(e.date),item=document.createElement('article');item.className='calendar-upcoming-item';item.tabIndex=0;
            const dateBox=document.createElement('div');dateBox.className='calendar-upcoming-date';
            const m=document.createElement('span');m.className='month';m.textContent=date.toLocaleDateString('en-US',{month:'short'});
            const d=document.createElement('span');d.className='day';d.textContent=date.getDate();dateBox.append(m,d);
            const info=document.createElement('div');info.className='calendar-upcoming-info';const title=document.createElement('h3');title.textContent=e.title;const time=document.createElement('p');time.textContent=e.time?formatTime(e.time):typeLabel(e.type);info.append(title,time);item.append(dateBox,info);
            const select=()=>{selectedDate=e.date;year=date.getFullYear();month=date.getMonth();renderAll();};item.addEventListener('click',select);item.addEventListener('keydown',ev=>{if(ev.key==='Enter'||ev.key===' '){ev.preventDefault();select();}});container.append(item);
        });
    }
    function renderSummary(){
        el('monthEventCount').textContent=events.filter(e=>{const d=parseDate(e.date);return d.getFullYear()===year&&d.getMonth()===month;}).length;
        const today=formatDate(new Date());el('upcomingEventCount').textContent=events.filter(e=>e.date>=today).length;el('todayEventCount').textContent=eventsOn(today).length;
    }
    function renderAll(){renderCalendar();renderSelected();renderUpcoming();renderSummary();}
    el('previousMonth').addEventListener('click',()=>{month--;if(month<0){month=11;year--;}renderAll();});
    el('nextMonth').addEventListener('click',()=>{month++;if(month>11){month=0;year++;}renderAll();});
    el('todayButton').addEventListener('click',()=>{const today=new Date();year=today.getFullYear();month=today.getMonth();selectedDate=formatDate(today);renderAll();});
    function openModal(){modal.classList.add('show');modal.setAttribute('aria-hidden','false');el('eventDate').value=selectedDate;document.body.style.overflow='hidden';el('eventTitle').focus();}
    function closeModal(){modal.classList.remove('show');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';el('addEventButton').focus();}
    el('addEventButton').addEventListener('click',openModal);el('closeModalButton').addEventListener('click',closeModal);el('cancelEventButton').addEventListener('click',closeModal);
    modal.addEventListener('click',e=>{if(e.target===modal)closeModal();});document.addEventListener('keydown',e=>{if(e.key==='Escape'&&modal.classList.contains('show'))closeModal();});
    form.addEventListener('submit',e=>{
        e.preventDefault();const title=el('eventTitle').value.trim(),date=el('eventDate').value;
        if(!title||!date)return;
        events.push({id:Date.now()+'-'+Math.random().toString(36).slice(2,9),title,date,time:el('eventTime').value,type:el('eventType').value,description:el('eventDescription').value.trim()});
        save();selectedDate=date;const d=parseDate(date);year=d.getFullYear();month=d.getMonth();renderAll();form.reset();closeModal();
    });
    renderAll();
});
