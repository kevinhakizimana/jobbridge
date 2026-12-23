import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import '../css/jobbridge.css';

const stages = ['saved', 'applied', 'interview', 'offer', 'closed'];
const blank = { title: '', company: '', location: '', work_mode: 'remote', stage: 'saved', follow_up_on: '', notes: '' };
async function request(url, method = 'GET', body) {
  const response = await fetch(url, { method, headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: body ? JSON.stringify(body) : undefined });
  if (response.status === 204) return null;
  const data = await response.json();
  if (!response.ok) throw new Error(data.message || 'Request failed');
  return data;
}
function App() {
  const [items, setItems] = useState([]);
  const [draft, setDraft] = useState(null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const reload = () => request('/pipeline').then(setItems);
  useEffect(() => { reload().catch(e => setError(e.message)).finally(() => setLoading(false)); }, []);
  async function save(event) {
    event.preventDefault();
    try { await request(draft.id ? `/pipeline/${draft.id}` : '/pipeline', draft.id ? 'PUT' : 'POST', draft); await reload(); setDraft(null); setError(''); }
    catch (e) { setError(e.message); }
  }
  async function remove(id) {
    if (!window.confirm('Delete this opportunity?')) return;
    try { await request(`/pipeline/${id}`, 'DELETE'); await reload(); setError(''); } catch (e) { setError(e.message); }
  }
  const change = e => setDraft({ ...draft, [e.target.name]: e.target.value });
  const field = (label, name, type = 'text', required = false) => <label>{label}<input name={name} type={type} required={required} value={draft[name] || ''} onChange={change}/></label>;
  return <main><header><div className="brand">JobBridge</div><button onClick={() => setDraft({ ...blank })}>Add opportunity</button></header>
    <section className="intro"><small>CAREER WORKSPACE</small><h1>Your application pipeline</h1><p>Organize opportunities and keep track of your next steps.</p></section>
    {error && <p role="alert" className="error">{error}</p>}
    {draft && <section className="editor"><h2>{draft.id ? 'Edit opportunity' : 'New opportunity'}</h2><form onSubmit={save}>
      {field('Job title','title','text',true)}{field('Company','company','text',true)}{field('Location','location')}
      <label>Work mode<select name="work_mode" value={draft.work_mode} onChange={change}>{['remote','hybrid','onsite'].map(s => <option key={s}>{s}</option>)}</select></label>
      <label>Stage<select name="stage" value={draft.stage} onChange={change}>{stages.map(s => <option key={s}>{s}</option>)}</select></label>
      {field('Follow up','follow_up_on','date')}<label>Notes<textarea name="notes" value={draft.notes || ''} onChange={change}/></label>
      <div><button>Save</button> <button type="button" className="secondary" onClick={() => setDraft(null)}>Cancel</button></div>
    </form></section>}
    <label className="search">Search opportunities<input value={search} onChange={e => setSearch(e.target.value)} placeholder="Title or company"/></label>
    {loading ? <p>Loading pipeline…</p> : <div className="board">{stages.map(stage => {
      const matches = items.filter(i => i.stage === stage && `${i.title} ${i.company}`.toLowerCase().includes(search.toLowerCase()));
      return <section className="column" key={stage}><h2>{stage} <span>{matches.length}</span></h2>{matches.length ? matches.map(item => <article key={item.id}><strong>{item.title}</strong><p>{item.company} · {item.work_mode}</p>{item.follow_up_on && <p>Follow up {item.follow_up_on}</p>}<div><button className="secondary" onClick={() => setDraft(item)}>Edit</button> <button className="secondary" onClick={() => remove(item.id)}>Delete</button></div></article>) : <p className="empty">No opportunities</p>}</section>;
    })}</div>}
  </main>;
}
createRoot(document.getElementById('root')).render(<App/>);
