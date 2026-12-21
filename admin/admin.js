// Administrace darovatvajicka.cz – formuláře se skládají podle lib/schema.json
(() => {
const B = window.BOOT;
let content = structuredClone(B.content), base = B.base, dirty = false;
const app = document.getElementById('app');
const $ = (s, el = document) => el.querySelector(s);
const h = (tag, attrs = {}, ...kids) => {
  const el = document.createElement(tag);
  for (const [k, v] of Object.entries(attrs)) {
    if (v == null || v === false) continue;
    if (k.startsWith('on')) el.addEventListener(k.slice(2), v);
    else if (k === 'class') el.className = v;
    else if (k === 'html') el.innerHTML = v;
    else el.setAttribute(k, v === true ? '' : v);
  }
  for (const c of kids.flat(Infinity)) if (c != null && c !== false) el.append(c.nodeType ? c : document.createTextNode(c));
  return el;
};
const api = async (a, body, isJson) => {
  const r = await fetch('?a=' + a, { method: 'POST', headers: Object.assign({ 'X-CSRF': B.csrf }, isJson ? { 'Content-Type': 'application/json' } : {}), body: isJson ? JSON.stringify(body) : body });
  let j; try { j = await r.json(); } catch { j = { ok: false, error: 'Server neodpověděl správně.' }; }
  if (r.status === 401) j.error = j.error || 'Byla jste odhlášena.';
  return j;
};
const toast = (msg, bad) => { const t = h('div', { class: 'toast' + (bad ? ' bad' : '') }, msg); document.body.append(t); setTimeout(() => t.remove(), 4200); };

/* ---------- stav uložení ---------- */
const status = $('#status'), saveBtn = $('#save');
const setDirty = d => { dirty = d; saveBtn.disabled = !d; status.textContent = d ? 'Máte neuložené změny.' : 'Všechny změny jsou uložené.'; status.className = d ? 'warn' : ''; };
addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

/* ---------- pole ---------- */
const counter = (inp, max) => {
  const c = h('span', { class: 'cnt' });
  const upd = () => { const n = inp.value.length; c.textContent = `${n} / ${max}`; c.classList.toggle('near', n > max * .9); };
  inp.addEventListener('input', upd); upd(); return c;
};
const autoGrow = ta => { const f = () => { ta.style.height = 'auto'; ta.style.height = ta.scrollHeight + 2 + 'px'; }; ta.addEventListener('input', f); requestAnimationFrame(f); };

function field(f, get, set, ctx = '') {
  const id = 'f' + Math.random().toString(36).slice(2, 9);
  const wrap = h('div', { class: 'fld fld-' + f.type });
  const lab = f.label ? h('label', { for: id }, f.label) : null;
  let inp, extra = null;
  switch (f.type) {
    case 'int':
      inp = h('input', { id, type: 'number', min: f.min, max: f.max, step: 1, value: get() ?? '' });
      inp.addEventListener('input', () => { set(inp.value === '' ? '' : Number(inp.value)); setDirty(true); });
      break;
    case 'select':
      inp = h('select', { id }, f.options.map(([v, l]) => h('option', { value: v, selected: v === get() }, l)));
      inp.addEventListener('change', () => { set(inp.value); setDirty(true); });
      break;
    case 'photo':
      return photoField(f, get, set, ctx);
    case 'area':
      inp = h('textarea', { id, maxlength: f.max, rows: f.rows || 2 });
      inp.value = get() ?? '';
      autoGrow(inp);
      break;
    default:
      inp = h('input', { id, type: f.type === 'email' ? 'email' : 'text', maxlength: f.max, value: get() ?? '' });
  }
  if (['text', 'area', 'email'].includes(f.type)) {
    inp.addEventListener('input', () => { set(inp.value); setDirty(true); });
    extra = counter(inp, f.max);
  }
  wrap.append(h('div', { class: 'lh' }, lab, extra), inp);
  if (f.help) wrap.append(h('p', { class: 'help' }, f.help));
  return wrap;
}

function photoField(f, get, set, ctx) {
  const src = p => !p ? '' : (p.startsWith('data:') ? p : '../' + p);
  const img = h('img', { alt: '', src: src(get()) });
  const pos = h('select', { title: 'Výřez fotky' }, h('option', { value: '0.15' }, 'Výřez: hlava nahoře'), h('option', { value: '0.3', selected: true }, 'Výřez: standard'), h('option', { value: '0.5' }, 'Výřez: střed'));
  const file = h('input', { type: 'file', accept: 'image/jpeg,image/png,image/webp', hidden: true });
  const btn = h('button', { type: 'button', class: 'ghost sm', onclick: () => file.click() }, get() ? 'Vyměnit fotku' : 'Nahrát fotku');
  file.addEventListener('change', async () => {
    const fl = file.files[0]; if (!fl) return;
    btn.disabled = true; btn.textContent = 'Nahrávám…';
    try {
      const blob = await shrink(fl, 1800);
      const fd = new FormData(); fd.append('foto', blob, 'foto.jpg'); fd.append('y', pos.value); fd.append('jmeno', ctx || 'foto');
      const j = await api('upload', fd);
      if (!j.ok) throw new Error(j.error);
      set(j.photo); img.src = src(j.photo); setDirty(true); btn.textContent = 'Vyměnit fotku';
    } catch (e) { toast(e.message || 'Nahrání se nepovedlo.', true); btn.textContent = get() ? 'Vyměnit fotku' : 'Nahrát fotku'; }
    btn.disabled = false; file.value = '';
  });
  return h('div', { class: 'fld fld-photo' }, h('div', { class: 'ph' }, img), h('div', {}, h('label', {}, f.label), h('div', { class: 'row' }, btn, pos), h('p', { class: 'help' }, 'Fotka se automaticky ořízne na výšku (3 : 4) a zmenší. Nejlépe portrét do pasu.'), file));
}

// zmenšení fotky v prohlížeči (fotky z telefonu mají i 25 Mpx – hosting by je nemusel zvládnout)
function shrink(file, max) {
  return new Promise((ok, no) => {
    const url = URL.createObjectURL(file), im = new Image();
    im.onload = () => {
      const s = Math.min(1, max / Math.max(im.naturalWidth, im.naturalHeight));
      const cv = document.createElement('canvas'); cv.width = Math.round(im.naturalWidth * s); cv.height = Math.round(im.naturalHeight * s);
      cv.getContext('2d').drawImage(im, 0, 0, cv.width, cv.height); URL.revokeObjectURL(url);
      cv.toBlob(b => b ? ok(b) : no(new Error('Fotku se nepodařilo zpracovat.')), 'image/jpeg', .9);
    };
    im.onerror = () => no(new Error('Tento soubor není fotka, kterou umí prohlížeč otevřít (zkuste JPG).'));
    im.src = url;
  });
}

function list(f, arr, rerender) {
  const box = h('div', { class: 'list' });
  const simple = !!f.item.type;
  const blank = () => simple ? '' : Object.fromEntries(f.item.map(sf => [sf.k, sf.type === 'select' ? sf.options[0][0] : sf.type === 'int' ? 0 : '']));
  const draw = () => {
    box.innerHTML = '';
    arr.forEach((it, i) => {
      const tools = h('div', { class: 'tools' },
        h('button', { type: 'button', title: 'Posunout nahoru', disabled: i === 0, onclick: () => { [arr[i - 1], arr[i]] = [arr[i], arr[i - 1]]; setDirty(true); draw(); } }, '↑'),
        h('button', { type: 'button', title: 'Posunout dolů', disabled: i === arr.length - 1, onclick: () => { [arr[i + 1], arr[i]] = [arr[i], arr[i + 1]]; setDirty(true); draw(); } }, '↓'),
        h('button', { type: 'button', title: 'Smazat', class: 'del', disabled: arr.length <= f.min, onclick: () => { if (!confirm(`Opravdu smazat: ${f.item_label} ${i + 1}?`)) return; arr.splice(i, 1); setDirty(true); draw(); } }, '✕'));
      if (simple) {
        const fl = field(Object.assign({ label: `${f.item_label} ${i + 1}` }, f.item), () => arr[i], v => arr[i] = v);
        box.append(h('div', { class: 'item simple' }, fl, tools));
      } else {
        const name = arr[i].name || arr[i].title || arr[i].q || '';
        const card = h('div', { class: 'item' }, h('div', { class: 'ih' }, h('b', {}, `${f.item_label} ${i + 1}`), h('span', { class: 'nm' }, name), tools));
        const grid = h('div', { class: 'ig' });
        f.item.forEach(sf => grid.append(field(sf, () => arr[i][sf.k], v => { arr[i][sf.k] = v; if (['name', 'title', 'q'].includes(sf.k)) card.querySelector('.nm').textContent = v; }, arr[i].name || '')));
        card.append(grid); box.append(card);
      }
    });
    box.append(h('button', { type: 'button', class: 'add', disabled: arr.length >= f.max, onclick: () => { arr.push(blank()); setDirty(true); draw(); box.lastElementChild.previousElementSibling?.querySelector('input,textarea')?.focus(); } },
      arr.length >= f.max ? `Maximum je ${f.max} položek` : `+ Přidat: ${f.item_label.toLowerCase()}`));
  };
  draw();
  return h('div', { class: 'fld fld-list' }, h('div', { class: 'lh' }, h('label', {}, f.label), h('span', { class: 'cnt' }, `${f.min}–${f.max} položek`)), f.help ? h('p', { class: 'help' }, f.help) : null, box);
}

/* ---------- záložka Obsah ---------- */
function renderContent() {
  const nav = h('nav', { class: 'side' }), main = h('div', { class: 'secs' });
  B.schema.forEach(sec => {
    const card = h('section', { class: 'sec', id: 's-' + sec.id }, h('h2', {}, sec.title));
    if (sec.type === 'list') card.append(list(sec, content[sec.id] ??= []));
    else sec.fields.forEach(f => {
      const obj = content[sec.id] ??= {};
      card.append(f.type === 'list' ? list(f, obj[f.k] ??= []) : field(f, () => obj[f.k], v => obj[f.k] = v));
    });
    main.append(card);
    nav.append(h('a', { href: '#s-' + sec.id }, sec.title));
  });
  app.replaceChildren(h('div', { class: 'obsah' }, nav, main));
  const tip = h('p', { class: 'tip' }, 'Upravujete jen texty – vzhled webu se nemění. Mezery za předložkami (v, k, s, z…) se doplní samy. Před zveřejněním si můžete zobrazit náhled.');
  main.prepend(tip);
}

/* ---------- záložka Přihlášky ---------- */
let apps = B.apps, filt = 'vse'; const openIds = new Set();
const fmtDate = s => new Date(s).toLocaleString('cs-CZ', { day: 'numeric', month: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });
const updCount = () => { const n = apps.filter(a => a.stav === 'nova').length; $('#newcount').textContent = n ? n : ''; };
function renderApps() {
  const keep = content.contact?.keep_months ?? 12;
  const flt = h('div', { class: 'flt' }, ...[['vse', 'Všechny'], ...Object.entries(B.stavy)].map(([k, l]) => h('button', { class: filt === k ? 'on' : '', onclick: () => { filt = k; renderApps(); } }, `${l} (${k === 'vse' ? apps.length : apps.filter(a => a.stav === k).length})`)),
    h('a', { class: 'ghost sm', href: '?a=csv' }, 'Stáhnout do Excelu (CSV)'));
  const rows = apps.filter(a => filt === 'vse' || a.stav === filt);
  const tbl = h('div', { class: 'apps' }, rows.length ? rows.map(appRow) : h('p', { class: 'empty' }, 'Žádné přihlášky.'));
  app.replaceChildren(h('div', { class: 'pane' }, h('h2', {}, 'Přihlášky dárkyň'),
    h('p', { class: 'help' }, `Přihlášky chodí i e-mailem koordinátorkám. V administraci se uchovávají ${keep} měsíců, pak se automaticky smažou (lhůtu lze změnit v sekci Kontakty a nastavení). Obsahují osobní údaje – po vyřízení je můžete smazat hned.`),
    flt, tbl));
  updCount();
}
function appRow(a) {
  const u = a.udaje || {};
  const det = h('div', { class: 'det', hidden: !openIds.has(a.id) },
    h('dl', {}, Object.entries(u).map(([k, v]) => [h('dt', {}, k), h('dd', {}, v)])),
    a.email_odeslan ? null : h('p', { class: 'warnbox' }, 'Upozornění: e-mail s touto přihláškou se nepodařilo odeslat. Kontaktujte prosím dárkyni podle údajů výše.'));
  const st = h('select', { onchange: async () => { const fd = new FormData(); fd.append('id', a.id); fd.append('stav', st.value); const j = await api('app', fd); if (j.ok) { apps = j.apps; toast('Stav uložen.'); const y = scrollY; renderApps(); scrollTo(0, y); } else toast(j.error, true); } },
    Object.entries(B.stavy).map(([k, l]) => h('option', { value: k, selected: k === a.stav }, l)));
  const note = h('textarea', { rows: 2, maxlength: 1000, placeholder: 'Interní poznámka (vidí jen administrace)' }); note.value = a.poznamka || '';
  note.addEventListener('change', async () => { const fd = new FormData(); fd.append('id', a.id); fd.append('poznamka', note.value); const j = await api('app', fd); if (j.ok) { apps = j.apps; toast('Poznámka uložena.'); } else toast(j.error, true); });
  const del = h('button', { class: 'del sm', onclick: async () => { if (!confirm('Smazat přihlášku natrvalo? Tuto akci nelze vrátit.')) return; const fd = new FormData(); fd.append('id', a.id); fd.append('op', 'delete'); const j = await api('app', fd); if (j.ok) { apps = j.apps; renderApps(); toast('Přihláška smazána.'); } else toast(j.error, true); } }, 'Smazat');
  det.append(h('div', { class: 'acts' }, h('label', {}, 'Stav ', st), note, del));
  const row = h('div', { class: 'app st-' + a.stav },
    h('button', { class: 'sum', 'aria-expanded': openIds.has(a.id) ? 'true' : 'false', onclick: e => { det.hidden = !det.hidden; det.hidden ? openIds.delete(a.id) : openIds.add(a.id); e.currentTarget.setAttribute('aria-expanded', String(!det.hidden)); } },
      h('span', { class: 'd' }, fmtDate(a.prijato)), h('b', {}, u['Jméno a příjmení'] || '—'), h('span', {}, `${u['Věk'] || '?'} let · ${u['Město'] || ''}`), h('span', { class: 'tg' }, B.stavy[a.stav] || a.stav)),
    det);
  return row;
}

/* ---------- záložka Zálohy ---------- */
let backups = B.backups;
function renderBackups() {
  app.replaceChildren(h('div', { class: 'pane' }, h('h2', {}, 'Zálohy obsahu'),
    h('p', { class: 'help' }, 'Před každým uložením se automaticky uloží předchozí verze textů. Obnovením se vrátí texty z vybrané chvíle (aktuální stav se před tím také zazálohuje). Uchovává se posledních 60 verzí.'),
    backups.length ? h('ul', { class: 'bk' }, backups.map(b => h('li', {}, h('span', {}, b.t + (b.f.includes('pred-obnovenim') ? ' (před obnovením)' : '')), h('button', { class: 'ghost sm', onclick: () => restore(b) }, 'Obnovit tuto verzi')))) : h('p', { class: 'empty' }, 'Zatím žádné zálohy – vzniknou při prvním uložení.')));
}
async function restore(b) {
  if (dirty && !confirm('Máte neuložené změny, obnovením se zahodí. Pokračovat?')) return;
  if (!confirm(`Obnovit texty webu ze zálohy ${b.t}? Web se hned změní.`)) return;
  const fd = new FormData(); fd.append('b', b.f);
  const j = await api('restore', fd);
  if (!j.ok) return toast(j.error, true);
  content = j.content; base = j.base; backups = j.backups; setDirty(false); toast('Záloha obnovena a zveřejněna.'); renderBackups();
}

/* ---------- záložka Heslo ---------- */
function renderPassword() {
  const f = h('form', { class: 'pane narrow', onsubmit: async e => {
    e.preventDefault(); const fd = new FormData(f);
    if (fd.get('nove') !== fd.get('nove2')) return toast('Nová hesla se neshodují.', true);
    const j = await api('password', fd); if (j.ok) { f.reset(); toast('Heslo změněno.'); } else toast(j.error, true);
  } },
    h('h2', {}, 'Změna hesla'), h('p', { class: 'help' }, 'Administrace má jedno společné heslo. Po změně ho sdělte všem, kdo web upravují.'),
    h('label', {}, 'Současné heslo', h('input', { type: 'password', name: 'stare', required: true, autocomplete: 'current-password' })),
    h('label', {}, 'Nové heslo (alespoň 10 znaků)', h('input', { type: 'password', name: 'nove', required: true, minlength: 10, autocomplete: 'new-password' })),
    h('label', {}, 'Nové heslo znovu', h('input', { type: 'password', name: 'nove2', required: true, minlength: 10, autocomplete: 'new-password' })),
    h('button', {}, 'Změnit heslo'));
  app.replaceChildren(f);
}

/* ---------- přepínání, uložení, náhled ---------- */
const tabs = { obsah: renderContent, prihlasky: renderApps, zalohy: renderBackups, heslo: renderPassword };
let tab = 'obsah';
document.querySelectorAll('#tabs button').forEach(b => b.addEventListener('click', () => {
  tab = b.dataset.tab; document.querySelectorAll('#tabs button').forEach(x => x.classList.toggle('on', x === b));
  document.body.dataset.tab = tab; tabs[tab](); scrollTo(0, 0);
}));
document.body.dataset.tab = 'obsah';

saveBtn.addEventListener('click', async () => {
  saveBtn.disabled = true; status.textContent = 'Ukládám…';
  const j = await api('save', { content, base }, true);
  if (!j.ok) {
    saveBtn.disabled = false; status.textContent = 'Neuloženo.'; status.className = 'warn';
    const box = h('div', { class: 'errs' }, h('b', {}, j.error), j.list ? h('ul', {}, j.list.map(x => h('li', {}, x))) : null, h('button', { onclick: () => box.remove() }, 'Zavřít'));
    document.querySelector('.errs')?.remove(); document.body.append(box); return;
  }
  content = j.content; base = j.base; backups = j.backups; setDirty(false);
  toast('Uloženo. Změny jsou na webu.');
  if (tab === 'obsah') { const y = scrollY; renderContent(); scrollTo(0, y); }
});
$('#preview').addEventListener('click', () => {
  const f = h('form', { method: 'post', action: '?a=preview', target: '_blank' }, h('input', { type: 'hidden', name: 'csrf', value: B.csrf }), h('input', { type: 'hidden', name: 'content', value: JSON.stringify(content) }));
  document.body.append(f); f.submit(); f.remove();
});

renderContent(); updCount();
})();
