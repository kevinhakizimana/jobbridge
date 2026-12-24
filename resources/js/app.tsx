import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import '../css/jobbridge.css';
type Row = Record<string, any>;
type Catalog = { companies: Row[]; candidates: Row[]; cvs: Row[]; jobs: Row[]; applications: Row[]; interviews: Row[]; events: Row[] };
const empty: Catalog = { companies: [], candidates: [], cvs: [], jobs: [], applications: [], interviews: [], events: [] };
const stages = ['submitted','under_review','shortlisted','interview','assessment','offered','hired','rejected','withdrawn'];
async function api(path: string, method = 'GET', body?: unknown) {
  const token = document.querySelector<HTMLMetaElement>('meta[name=csrf-token]')!.content;
  const r = await fetch('/recruitment/' + path, { method, headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token }, body: body ? JSON.stringify(body) : undefined });
  const d = await r.json();
  if (!r.ok) throw new Error(d.message || 'Request failed');
  return d;
}
function App() {
  const [data, setData] = useState<Catalog>(empty);
  const [page, setPage] = useState('Discover');
  const [form, setForm] = useState('');
  const [error, setError] = useState('');
  const [notice, setNotice] = useState('');
  const [query, setQuery] = useState('');
  const [jobs, setJobs] = useState<Row[]>([]);
  const [next, setNext] = useState(false);
  const [currentPage, setCurrentPage] = useState(1);
  async function load(q = query, n = currentPage) {
    try {
      const [c,j] = await Promise.all([api('catalog'),api('jobs?q=' + encodeURIComponent(q) + '&page=' + n)]);
      setData(c); setJobs(j.data); setNext(!!j.next_page_url); setError('');
    } catch (e) { setError((e as Error).message); }
  }
  useEffect(() => { void load('',1); }, []);
  async function send(path: string, body: Row, method = 'POST') {
    try { await api(path,method,body); setForm(''); setNotice('Changes saved.'); await load(); }
    catch (e) { setError((e as Error).message); setNotice(''); }
  }
  function submit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault(); const d: Row = Object.fromEntries(new FormData(e.currentTarget));
    for (const key of Object.keys(d)) {
      if (key.endsWith('_id') || ['salary_min','salary_max'].includes(key)) d[key] = d[key] === '' ? null : Number(d[key]);
    }
    void send(form,d);
  }
  const input = (label: string, name: string, type = 'text', required = true) => <label>{label}<input name={name} type={type} required={required}/></label>;
  const select = (label: string, name: string, options: Row[], labelKey = 'name') => <label>{label}<select name={name} required><option value="">Select</option>{options.map(o => <option key={o.id} value={o.id}>{o[labelKey]}</option>)}</select></label>;
  const choices = (label: string, name: string, values: string[]) => <label>{label}<select name={name}>{values.map(v => <option key={v}>{v}</option>)}</select></label>;
  return <main><header><strong>JobBridge</strong><span>Recruitment workspace</span></header>
    <nav>{['Discover','Companies','Candidates','Recruitment','Interviews'].map(p => <button key={p} className={p === page ? 'active' : ''} onClick={() => {setPage(p); setForm(''); setNotice('');}}>{p}</button>)}</nav>
    <h1>{page}</h1>{error && <p role="alert">{error}</p>}{notice && <p role="status">{notice}</p>}
    {page === 'Discover' && <><form className="search" onSubmit={e => {e.preventDefault(); setCurrentPage(1); void load(query,1);}}>
      <input placeholder="Search job titles" value={query} onChange={e => setQuery(e.target.value)}/><button>Search</button></form>
      {jobs.map(j => <article key={j.id}><small>{j.company_name}</small><h2>{j.title}</h2><p>{j.location} · {j.work_mode} · {j.employment_type}</p><p>{j.description}</p><p>{j.requirements}</p>
        <button onClick={() => setForm('applications:' + j.id)}>Apply</button>
        {form === 'applications:' + j.id && <form onSubmit={e => {e.preventDefault(); const d: Row = Object.fromEntries(new FormData(e.currentTarget)); void send('applications', { ...d, job_post_id: j.id, candidate_id: Number(d.candidate_id), candidate_cv_id: Number(d.candidate_cv_id) });}}>
          {select('Candidate','candidate_id',data.candidates)}{select('CV version','candidate_cv_id',data.cvs,'label')}<label>Cover letter<textarea name="cover_letter" required/></label><button>Submit application</button></form>}</article>)}
      {!jobs.length && <p>No published jobs found.</p>}
      <button disabled={currentPage <= 1} onClick={() => {setCurrentPage(currentPage-1); void load(query,currentPage-1);}}>Previous</button>
      <button disabled={!next} onClick={() => {setCurrentPage(currentPage+1); void load(query,currentPage+1);}}>Next</button></>}
    {page === 'Companies' && <><nav><button onClick={() => setForm('companies')}>Add company</button><button onClick={() => setForm('jobs')}>Create job</button></nav>
      {data.companies.map(c => <article key={c.id}><h2>{c.name}</h2><p>{c.industry} · {c.location}</p></article>)}
      {data.jobs.map(j => <article key={j.id}><strong>{j.title}</strong><p>{j.company_name} · {j.status}</p>
        <button onClick={() => void send('jobs/' + j.id,{ status: j.status === 'published' ? 'paused' : 'published' },'PATCH')}>{j.status === 'published' ? 'Pause' : 'Publish'}</button></article>)}</>}
    {page === 'Candidates' && <><nav><button onClick={() => setForm('candidates')}>Add candidate</button><button onClick={() => setForm('cvs')}>Add CV version</button></nav>
      {data.candidates.map(c => <article key={c.id}><h2>{c.name}</h2><p>{c.location} · {c.skills}</p><p>{c.summary}</p>
        {data.cvs.filter(v => v.candidate_id === c.id).map(v => <small key={v.id}>{v.label} </small>)}</article>)}</>}
    {page === 'Recruitment' && <div className="board">{stages.map(stage => <section key={stage}><h2>{stage.replace('_',' ')}</h2>
      {data.applications.filter(a => a.status === stage).map(a => <article key={a.id}><strong>{a.candidate_name}</strong><p>{a.job_title}</p>
        {!['hired','rejected','withdrawn'].includes(stage) && <><select value={stage} onChange={e => void send('applications/' + a.id,{ status: e.target.value },'PATCH')}>{stages.map(s => <option key={s}>{s}</option>)}</select>
        <button onClick={() => setForm('interviews:' + a.id)}>Schedule interview</button>
        {form === 'interviews:' + a.id && <form onSubmit={e => {e.preventDefault(); const d: Row = Object.fromEntries(new FormData(e.currentTarget)); void send('interviews',{ ...d, application_id: a.id });}}>
          {input('Date and time','scheduled_at','datetime-local')}{input('Location or meeting URL','location')}{choices('Type','type',['phone','online','onsite'])}<button>Schedule</button></form>}</>}</article>)}</section>)}</div>}
    {page === 'Interviews' && data.interviews.map(i => <article key={i.id}><strong>{i.type} · Application {i.application_id}</strong><p>{i.scheduled_at} · {i.location}</p>
      <form onSubmit={e => {e.preventDefault(); void send('interviews/' + i.id, Object.fromEntries(new FormData(e.currentTarget)),'PATCH');}}>
        <label>Feedback<textarea name="feedback" defaultValue={i.feedback || ''} required/></label><button>Save feedback</button></form></article>)}
    {form && !form.includes(':') && <form onSubmit={submit}><h2>{form}</h2>
      {form === 'companies' && <>{input('Company name','name')}{input('Industry','industry','text',false)}{input('Location','location','text',false)}<label>Description<textarea name="description"/></label></>}
      {form === 'candidates' && <>{input('Name','name')}{input('Email','email','email')}{input('Location','location','text',false)}{input('Skills','skills','text',false)}<label>Summary<textarea name="summary"/></label></>}
      {form === 'cvs' && <>{select('Candidate','candidate_id',data.candidates)}{input('Version label','label')}<label>CV content<textarea name="content" required/></label></>}
      {form === 'jobs' && <>{select('Company','company_id',data.companies)}{input('Title','title')}{input('Location','location')}
        {choices('Work mode','work_mode',['remote','hybrid','onsite'])}{choices('Employment','employment_type',['full_time','part_time','contract','internship'])}
        {input('Skills','skills','text',false)}{input('Experience','experience','text',false)}{input('Minimum salary','salary_min','number',false)}{input('Maximum salary','salary_max','number',false)}
        {input('Currency','currency')}{input('Deadline','deadline','date',false)}{choices('Status','status',['draft','published','paused','closed'])}
        <label>Description<textarea name="description" required/></label><label>Requirements<textarea name="requirements"/></label></>}
      <button>Save</button><button type="button" onClick={() => setForm('')}>Cancel</button></form>}
  </main>;
}
createRoot(document.getElementById('root')!).render(<App/>);
