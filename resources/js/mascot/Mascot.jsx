import { useEffect, useRef, useState } from 'react';
import MascotAvatar from './MascotAvatar';

import { unlockAudio, startMusic, playFeedback } from './audio';

const duration = 30000;
function newRound(ids) {
    return { ids, index: 0, score: 0, expired: 0, winStreak: 0, lossStreak: 0, potChoices: {}, round: crypto.randomUUID?.() ?? String(Date.now()), deadline: Date.now() + duration };
}
function readRanks() {
    try {
        const rows = JSON.parse(localStorage.getItem('vcraft.quiz.ranks') || '[]');
        return Array.isArray(rows) ? rows.filter(row => row && Number.isInteger(row.score) && row.total > 0) : [];
    } catch { return []; }
}
function recordRound(state, total) {
    const rows = readRanks().filter(row => row.round !== state.round);
    rows.push({ round: state.round, score: state.score, total, date: Date.now() });
    rows.sort((a,b) => b.score / b.total - a.score / a.total || a.date - b.date);
    try { localStorage.setItem('vcraft.quiz.ranks', JSON.stringify(rows.slice(0, 10))); } catch { /* Duyệt riêng tư. */ }
    return rows.slice(0, 10);
}
function readSavedRound(full) {
    try {
        const name = full ? 'vc_mascot_game=' : 'vc_mascot_widget=';
        const cookies = document.cookie.split('; ');
        const raw = cookies.find(row => row.startsWith(name));
        const legacy = full && !raw ? cookies.find(row => row.startsWith('vc_mascot=')) : null;
        return raw ? JSON.parse(decodeURIComponent(raw.slice(name.length))) : legacy ? JSON.parse(decodeURIComponent(legacy.slice(10))) : null;
    } catch { return null; }
}
function readBestStreaks() {
    try {
        const saved = JSON.parse(localStorage.getItem('vcraft.quiz.best-streaks') || 'null');
        return saved && Number.isInteger(saved.win) && Number.isInteger(saved.loss) ? saved : null;
    } catch { return null; }
}
function saveBestStreaks(win, loss) {
    const best = readBestStreaks() || { win: 0, loss: 0 };
    try { localStorage.setItem('vcraft.quiz.best-streaks', JSON.stringify({ win: Math.max(best.win, win), loss: Math.max(best.loss, loss) })); } catch { /* Trình duyệt có thể chặn lưu trữ. */ }
}

function GameLobby({ ranks, onStart, productsUrl }) {
    const [panel, setPanel] = useState(null);
    const bestStreaks = readBestStreaks();
    const [greeting, setGreeting] = useState(false);
    useEffect(() => {
        if (!greeting) return;
        const timer = window.setTimeout(() => setGreeting(false), 2500);
        return () => window.clearTimeout(timer);
    }, [greeting]);
    const saved = readSavedRound(true);
    const count = saved?.ids?.split?.('.').length || 10;
    const resume = Number.isInteger(saved?.index) && saved.index >= 0 && saved.index <= count;
    return <div className="game-lobby">
        <section className="game-lobby__hero">
            <button type="button" className="game-lobby__portrait" aria-label="Chạm vào Bé Bình Gốm" onClick={() => setGreeting(Date.now())}><MascotAvatar mood={greeting ? 'petted' : 'hello'}/></button>
            <span className="game-lobby__greeting" role="status">{greeting ? 'Hihi, chào bạn nhé!' : ''}</span>
            <div className="game-lobby__copy">
                <p className="game-lobby__label">Trò chơi làng nghề</p>
                <h1>Khám phá<br/><em>Bát Tràng</em></h1>
                <p>Từ đất sét đến lớp men cuối cùng, bạn biết bao nhiêu về nghề gốm?</p>
                <div className="game-lobby__rules"><span>10 câu hỏi</span><span>30 giây mỗi câu</span></div>
                <p className="game-lobby__brief">Trả lời đúng để mở từng công đoạn, cùng bé tạo nên chiếc bình của riêng bạn.</p>
                <button onClick={onStart}><span aria-hidden="true">▶</span> {resume ? (saved.index === count ? 'Xem kết quả lượt trước' : `Tiếp tục câu ${saved.index + 1}/${count}`) : 'Bắt đầu chơi'}</button>
            </div>
        </section>
        <aside className="game-lobby__side">
            <div className="game-lobby__guide"><MascotAvatar/><div><small>Bạn đồng hành</small><h2>Bé Bình Gốm</h2></div></div>
            <div className="game-lobby__stats game-lobby__stats--three" aria-label="Thành tích trên trình duyệt này">
                <div><small>Điểm cao nhất</small><strong>{ranks.length ? ranks[0].score + '/' + ranks[0].total : '—'}</strong></div>
                <div><small>Chuỗi đúng dài nhất</small><strong>{bestStreaks?.win ?? '—'}</strong></div>
                <div><small>Chuỗi sai dài nhất</small><strong>{bestStreaks?.loss ?? '—'}</strong></div>
            </div>
            <p className="game-lobby__stats-note">Thành tích lưu trên trình duyệt này. Chuỗi được ghi từ lượt chơi sau bản cập nhật.</p>
            <nav className="game-lobby__actions" aria-label="Khám phá game">
                <a href={productsUrl}><strong>Mua sản phẩm</strong><small>Khám phá gốm từ các hộ sản xuất</small><span aria-hidden="true">↗</span></a>
                <button type="button" aria-expanded={panel === 'ranks'} aria-controls="lobby-ranks" onClick={() => setPanel(panel === 'ranks' ? null : 'ranks')}><strong>Bảng xếp hạng</strong><small>Xem các lượt chơi trên trình duyệt này</small><span aria-hidden="true">{panel === 'ranks' ? '−' : '+'}</span></button>
                <button type="button" aria-expanded={panel === 'intro'} aria-controls="lobby-intro" onClick={() => setPanel(panel === 'intro' ? null : 'intro')}><strong>Giới thiệu game</strong><small>Tìm hiểu cách chơi cùng Bé Bình Gốm</small><span aria-hidden="true">{panel === 'intro' ? '−' : '+'}</span></button>
            </nav>
            <div id="lobby-ranks" hidden={panel !== 'ranks'}>
            <div className="game-lobby__section-heading"><div><h3>Bảng xếp hạng</h3><small>Top 10 trên trình duyệt này</small></div><span aria-hidden="true">✦</span></div>
            {ranks.length ? <ol>{ranks.map(row => <li key={row.round}>{new Date(row.date).toLocaleDateString('vi-VN')} <b>{row.score}/{row.total}</b></li>)}</ol>
                : <p>Hoàn thành lượt chơi đầu tiên để ghi điểm.</p>}
            </div>
            <div id="lobby-intro" hidden={panel !== 'intro'}>
            <div className="game-lobby__howto"><strong>Cùng bé làm một chiếc bình</strong><p>Mỗi câu có 30 giây. Chọn đất ngay khi bắt đầu; trả lời đúng 2, 4 và 6 câu để mở lựa chọn dáng, hoa văn và men. Mỗi công đoạn có 4 kiểu, bạn có thể đổi lựa chọn khi đã mở khóa. Đạt 8 câu đúng để hoàn thiện. Đồng hồ vẫn chạy khi chọn bình, tải lại hoặc rời trang.</p><div><span>01 · Đất sét</span><span>02 · Tạo hình</span><span>03 · Hoa văn</span><span>04 · Tráng men</span><span>05 · Thành phẩm</span></div></div>
            </div>
        </aside>
    </div>;
}

function progress(questions, full) {
    const ids = questions.map(q => q.id).join('.');
    const fresh = newRound(ids);
    try {
        const saved = readSavedRound(full);
        if (saved?.ids === ids && Number.isInteger(saved.index) && saved.index >= 0 && saved.index <= questions.length &&
            Number.isInteger(saved.score) && saved.score >= 0 && saved.score <= saved.index) return { ...fresh, ...saved };
    } catch { /* Lượt chơi mới khi cookie hết hạn hoặc sai định dạng. */ }
    return fresh;
}
function selectQuestions(pool, saved) {
    const ids = typeof saved?.ids === 'string' ? saved.ids.split('.') : [];
    const byId = new Map(pool.map(item => [String(item.id), item]));
    if (ids.length && ids.every(id => byId.has(id)) && saved.index <= ids.length) return ids.map(id => byId.get(id));
    const items = [...pool];
    for (let i = items.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [items[i], items[j]] = [items[j], items[i]];
    }
    return items.slice(0, 10);
}
function save(state, full) {
    document.cookie = (full ? 'vc_mascot_game=' : 'vc_mascot_widget=') + encodeURIComponent(JSON.stringify(state)) +
        '; Max-Age=604800; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
}
function clearSavedRound(full) {
    document.cookie = (full ? 'vc_mascot_game=' : 'vc_mascot_widget=') + '; Max-Age=0; Path=/; SameSite=Lax';
    if (full) document.cookie = 'vc_mascot=; Max-Age=0; Path=/; SameSite=Lax';
}

function HintBubble({ text, level, total }) {
    return <p className="mascot__hint" role="status"><strong>Gợi ý {level}/{total}</strong> · {text}</p>;
}
function ScoreBar({ score, total }) {
    return <span>Điểm {score}/{total}</span>;
}
// GT 4.4.4: thứ tự ổn định trong lượt, chỉ số gửi về server vẫn là chỉ số gốc.
function optionOrder(question, round) {
    const order = question.options.map((_, index) => index);
    let seed = [...`${round}:${question.id}`].reduce((value, char) => Math.imul(value ^ char.charCodeAt(0), 16777619) >>> 0, 2166136261) || 1;
    for (let i = order.length - 1; i > 0; i--) {
        seed ^= seed << 13;
        seed ^= seed >>> 17;
        seed ^= seed << 5;
        const j = Math.floor(((seed >>> 0) / 4294967296) * (i + 1));
        [order[i], order[j]] = [order[j], order[i]];
    }
    return order;
}
const potOptions = [
    { name: 'Đất sét', items: ['Đỏ gạch', 'Trắng ngà', 'Xám', 'Nâu đất'] },
    { name: 'Dáng bình', items: ['Tròn', 'Cao', 'Bầu', 'Cổ dài'] },
    { name: 'Hoa văn', items: ['Hoa sen', 'Sóng nước', 'Tre', 'Mây'] },
    { name: 'Men', items: ['Trắng ngà', 'Men ngọc', 'Men lam', 'Men nâu'] },
];
function PotPreview({ choices }) {
    const shape = choices[1];
    const finish = choices[3] == null ? 'clay-' + (choices[0] ?? 1) : 'glaze-' + choices[3];
    // B11: hàng ảnh có chiều cao khác nhau; căn theo vùng thực tế để không lẫn bình kế tiếp.
    const decoratedRows = [
        { top: '0%', ratio: '313.5 / 295' },
        { top: '32.45%', ratio: '313.5 / 345' },
        { top: '64.71%', ratio: '313.5 / 265' },
        { top: '100%', ratio: '313.5 / 349' },
    ];
    return <div className="mascot__pot-preview" role="img" aria-label={shape == null ? 'Đất sét đã chọn' : 'Chiếc bình theo dáng, hoa văn và men bạn đã chọn'}>
        {shape == null
            ? <span className="mascot__pot-preview-clay" style={{ backgroundPosition: `${(choices[0] ?? 1) * 100 / 3}% 0%` }}/>
            : choices[2] == null
                ? <span className={`mascot__pot-preview-shape mascot__pot-preview-shape--${finish}`} style={{ backgroundPosition: `${shape * 100 / 3}% center` }}/>
                : <span className={`mascot__pot-preview-decorated mascot__pot-preview-shape--${finish}`} style={{ aspectRatio: decoratedRows[shape].ratio, backgroundPosition: `${choices[2] * 100 / 3}% ${decoratedRows[shape].top}` }}/>
        }
    </div>;
}
function PotJourney({ score, choices, onChoose }) {
    const unlocked = Math.min(3, Math.floor(score / 2));
    const [selectedStage, setSelectedStage] = useState(null);
    const stage = selectedStage === null ? unlocked : Math.min(selectedStage, unlocked);
    return <div className="mascot__pot-journey"><strong>Chiếc bình của bạn</strong><PotPreview choices={choices} id="journey"/><span>{score >= 8 ? 'Đã mở khóa hoàn thiện!' : `${Math.min(score, 8)}/8 câu đúng để hoàn thiện`}</span><progress max="8" value={Math.min(score, 8)} aria-label="Tiến độ làm bình"/>
        <div className="mascot__pot-tabs" aria-label="Công đoạn làm bình">{potOptions.map((item, index) => <button type="button" key={item.name} disabled={index > unlocked} aria-pressed={index === stage} onClick={() => setSelectedStage(index)}>{item.name}{index > unlocked ? ` (${index * 2} đúng)` : ''}</button>)}</div>
        <span>Chọn một kiểu {potOptions[stage].name.toLowerCase()}:</span>
        <div className="mascot__pot-options">{potOptions[stage].items.map((item, index) => <button type="button" key={item} aria-pressed={choices[stage] === index} onClick={() => onChoose(stage, index)}><span className="mascot__pot-icon" aria-hidden="true" style={{ backgroundPosition: `${index * 100 / 3}% ${stage * 100 / 3}%` }}/><small>{item}</small></button>)}</div>
        <p>Đã chọn: {potOptions.map((option, index) => choices[index] == null ? null : `${option.name}: ${option.items[choices[index]]}`).filter(Boolean).join(' · ') || 'chưa có'}</p>
    </div>;
}
function Celebration() {
    return <div className="mascot__celebration" aria-hidden="true">
        {Array.from({ length: 54 }, (_, index) => <i key={index} style={{ '--x': `${(index * 37) % 100}%`, '--delay': `${(index % 14) * 0.16}s` }}/>) }
        {Array.from({ length: 5 }, (_, index) => <span key={index} className={`mascot__firework mascot__firework--${index + 1}`}><span>✦</span></span>)}
    </div>;
}
function KilnReveal({ choices, onReveal }) {
    return <div className="mascot__kiln-scene" role="group" aria-label="Bé Bình Gốm mang sản phẩm của bạn ra khỏi lò">
        <div className="mascot__kiln-glow" aria-hidden="true"/>
        <div className="mascot__kiln" aria-hidden="true"><div className="mascot__kiln-arch"><span className="mascot__kiln-door mascot__kiln-door--left"/><span className="mascot__kiln-door mascot__kiln-door--right"/></div></div>
        <div className="mascot__kiln-arrival"><span className="mascot__kiln-carry" aria-hidden="true"/><button type="button" className="mascot__kiln-carried-pot" aria-label="Xem sản phẩm của bạn và kết quả" onClick={onReveal}><PotPreview choices={choices}/></button></div>
    </div>;
}
function ResultFrame({ full, children }) {
    if (!full) return children;
    return <div className="mascot__result-world">
        {children}
    </div>;
}
function GameResult({ state, total, full, onReturn }) {
    const [scene, setScene] = useState(() => full ? 'kiln' : 'result');
    const [remaining, setRemaining] = useState(10);
    useEffect(() => {
        if (scene === 'kiln') {
            const deadline = Date.now() + 10000;
            const timer = window.setInterval(() => {
                const left = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
                setRemaining(left);
                if (left === 0) setScene('result');
            }, 200);
            return () => window.clearInterval(timer);
        }
    }, [scene]);
    if (scene === 'kiln') return <ResultFrame full={full}><div className="mascot__kiln-screen"><p className="mascot__results-label">MỘT MÓN QUÀ TỪ BÁT TRÀNG</p><h3>Bé Bình Gốm mang sản phẩm đến rồi!</h3><KilnReveal choices={state.potChoices || {}} onReveal={() => setScene('result')}/><p>Chạm vào sản phẩm để xem kết quả · Tự mở sau {remaining} giây</p><button type="button" className="mascot__kiln-skip" onClick={() => setScene('result')}>Xem sản phẩm ngay</button></div></ResultFrame>;
    return <ResultFrame full={full}><div className="mascot__results mascot__results--celebrate"><Celebration/><div className="mascot__results-content"><p className="mascot__results-label">HÀNH TRÌNH BÁT TRÀNG</p><h3>{state.score >= 8 ? 'Tuyệt vời, bạn đã thắng!' : 'Hoàn thành lượt chơi!'}</h3><p>Bé Bình Gốm chúc mừng bạn đã khám phá làng nghề!</p>{full && <div className="mascot__result-pot"><strong>Sản phẩm của bạn</strong><PotPreview choices={state.potChoices || {}}/><small>{state.score >= 8 && [0, 1, 2, 3].every(stage => state.potChoices?.[stage] != null) ? 'Chiếc bình đã hoàn thiện' : 'Sản phẩm ở công đoạn bạn đã chọn'}</small></div>}<strong className="mascot__results-score">{state.score}<small> / {total}</small></strong><p className="mascot__results-summary">{state.score} câu đúng · {Math.max(0, total - state.score - (state.expired || 0))} câu sai · {state.expired || 0} hết giờ</p><button type="button" onClick={onReturn}>{full ? 'Về sảnh Game' : 'Chơi lại'}</button></div></div></ResultFrame>;
}
function QuestionCard({ question, onAnswer, result, busy, round }) {
    return <><h3>{question.question}</h3><div className="mascot__options">{optionOrder(question, round).map((originalIndex, index) =>
        <button type="button" key={originalIndex} disabled={busy || !!result} onClick={() => onAnswer(originalIndex)}
            className={result?.correct_index === originalIndex ? 'mascot__option--correct' : result?.selected === originalIndex ? 'mascot__option--wrong' : ''}>
            <b>{'ABCD'[index]}</b> {question.options[originalIndex]}
            {result?.correct_index === originalIndex && <small>✓ Đáp án đúng</small>}
            {!result?.correct && result?.selected === originalIndex && <small>✕ Bạn đã chọn</small>}
        </button>)}</div></>;
}

export default function Mascot({ config }) {
    const full = config.full === '1';
    const [open, setOpen] = useState(full);
    const [started, setStarted] = useState(!full);
    const [questions, setQuestions] = useState(null);
    const questionPool = useRef([]);
    const stateRef = useRef(null);
    const [state, setState] = useState(null);
    const [hint, setHint] = useState(0);
    const [result, setResult] = useState(null);
    const [busy, setBusy] = useState(false);
    const [error, setError] = useState('');
    const [retry, setRetry] = useState(0);
    const [seconds, setSeconds] = useState(30);
    const [audioEnabled, setAudioEnabled] = useState(true);
    const [ranks, setRanks] = useState(readRanks);
    const [rankingOpen, setRankingOpen] = useState(false);
    const [interaction, setInteraction] = useState(null);
    const [hovered, setHovered] = useState(false);
    const lock = useRef(false);
    const trigger = useRef(null);
    const closeButton = useRef(null);
    useEffect(() => {
        if (!interaction) return;
        const timer = setTimeout(() => setInteraction(null), 2500);
        return () => clearTimeout(timer);
    }, [interaction]);
    function interact(kind) {
        setInteraction({ kind, id: Date.now() });
    }
    useEffect(() => {
        if (!open || !started || questions !== null) return;
        const abort = new AbortController();
        setError('');
        const listUrl = new URL(config.list, window.location.href);
        listUrl.searchParams.set('limit', '30');
        fetch(listUrl, { signal: abort.signal, headers: { Accept: 'application/json' } })
            .then(async response => {
                if (!response.ok) throw new Error();
                const { data } = await response.json();
                if (!abort.signal.aborted) { questionPool.current = data; const selected = selectQuestions(data, readSavedRound(full)); const restored = progress(selected, full);
                    // Giữ thời hạn đã lưu khi tải lại; lượt cũ thiếu thời hạn nhận thời hạn mới.
                    if (!Number.isFinite(restored.deadline)) restored.deadline = Date.now() + duration;
                    // B11: lượt cũ không được giữ lựa chọn của các công đoạn chưa mở khóa.
                    const unlocked = Math.min(3, Math.floor((restored.score + Number(!!restored.feedback?.correct)) / 2));
                    restored.potChoices = Object.fromEntries(Object.entries(restored.potChoices || {}).filter(([stage, value]) => Number.isInteger(Number(stage)) && Number(stage) >= 0 && Number(stage) <= unlocked && Number.isInteger(value) && value >= 0 && value < 4));
                    stateRef.current = restored; save(restored, full); setSeconds(Math.max(0, Math.ceil((restored.deadline - Date.now()) / 1000))); setState(restored); setResult(restored.feedback ?? null); if (restored.pendingAnswer) setError('Chưa gửi được đáp án. Hãy thử gửi lại.'); setQuestions(selected); }
            }).catch(e => { if (e.name !== 'AbortError') setError('Chưa tải được câu hỏi.'); });
        return () => abort.abort();
    }, [open, started, questions, retry, config.list, full]);

    function close() { setOpen(false); trigger.current?.focus(); }
    useEffect(() => { if (open && !full) closeButton.current?.focus(); }, [open, full]);
    const question = questions?.[state?.index];
    const visibleHints = question ? question.hints.filter(text => !question.options.some(option => text.trim().toLocaleLowerCase('vi') === option.trim().toLocaleLowerCase('vi'))) : [];
    useEffect(() => {
        if (audioEnabled && open && started && question) return startMusic();
    }, [audioEnabled, open, started, !!question]);
    useEffect(() => {
        if (!question || result || state?.pendingAnswer) return;
        const update = () => setSeconds(Math.max(0, Math.ceil((state.deadline - Date.now()) / 1000)));
        update();
        const timer = setInterval(update, 200);
        return () => clearInterval(timer);
    }, [question, state?.deadline, state?.pendingAnswer, result]);
    useEffect(() => {
        if (question && !result && !busy && !error && seconds === 0 && Date.now() >= state.deadline) answer(null);
    }, [question, result, busy, error, seconds]);
    async function answer(index, retryPending = false) {
        if (lock.current || result || !question) return;
        const pending = stateRef.current?.pendingAnswer;
        if (pending && !retryPending) return;
        if (pending) index = pending.index;
        else {
            if (Date.now() >= state.deadline) index = null;
            const updated = { ...stateRef.current, pendingAnswer: { index } };
            stateRef.current = updated; setState(updated); save(updated, full);
        }
        lock.current = true;
        setBusy(true); setError('');
        try {
            const response = await fetch(config.answer.replace('QUESTION', question.id), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ answer_index: index })
            });
            if (!response.ok) throw new Error();
            const feedback = await response.json();
            feedback.selected = index;
            setResult(feedback);
            const updated = { ...stateRef.current, feedback, pendingAnswer: null };
            stateRef.current = updated; setState(updated); save(updated, full);
            if (audioEnabled && open) playFeedback(feedback.correct);
        } catch { setError('Chưa gửi được đáp án. Lựa chọn của bạn đã được giữ lại, hãy thử gửi lại.'); }
        finally { lock.current = false; setBusy(false); }
    }
    function advance(restart = false) {
        const replayQuestions = restart ? selectQuestions(questionPool.current, null) : null;
        const next = restart ? newRound(replayQuestions.map(item => item.id).join('.')) : {
            ...state, index: state.index + 1, score: state.score + Number(result.correct),
            expired: state.expired + Number(result.selected === null),
            winStreak: result.correct ? (state.winStreak || 0) + 1 : 0,
            lossStreak: result.correct ? 0 : (state.lossStreak || 0) + 1,
            feedback: null, deadline: Date.now() + duration
        };
        if (!restart) saveBestStreaks(next.winStreak, next.lossStreak);
        if (next.index === questions.length) { setRanks(recordRound(next, questions.length)); setRankingOpen(true); }
        setSeconds(30);
        if (restart) { setRankingOpen(false); setQuestions(replayQuestions); }
        stateRef.current = next;
        setState(next); save(next, full); setHint(0); setResult(null); setError('');
    }
    function choosePot(stage, choice) {
        const current = stateRef.current;
        const next = { ...current, potChoices: { ...current.potChoices, [stage]: choice }, feedback: result };
        stateRef.current = next; setState(next); save(next, full);
    }
    if (full && !started) return <GameLobby ranks={ranks} productsUrl={config.products} onStart={() => { unlockAudio(); setStarted(true); }}/>;
    const Title = full ? 'h1' : 'h2';
    const currentWins = result ? (result.correct ? (state.winStreak || 0) + 1 : 0) : (state?.winStreak || 0);
    const currentLosses = result ? (result.correct ? 0 : (state.lossStreak || 0) + 1) : (state?.lossStreak || 0);
    const mood = result ? (currentWins >= 2 ? 'winning' : currentLosses >= 2 ? 'losing' : result.correct ? 'correct' : 'encourage') : (hovered ? 'hello' : hint ? 'hint' : seconds <= 10 && question ? 'waiting' : 'idle');
    const companionMessage = interaction?.kind === 'head' ? 'Hihi, nhột quá!' : interaction?.kind === 'body' ? 'Cốc cốc! Bình gốm xin chào!' : result ? (result.correct ? 'Giỏi quá! Mình cùng khám phá tiếp nhé!' : 'Không sao, mình học thêm điều mới rồi!') : hint ? 'Mình có một gợi ý cho bạn đây!' : question ? 'Bạn cứ từ từ suy nghĩ nhé!' : 'Chạm vào đầu hoặc thân bé nhé!';
    return <div className={'mascot ' + (full ? 'mascot--full' : 'mascot--widget')}>
        {!full && <button ref={trigger} className="mascot__trigger" aria-label="Khám phá cùng Bé Bình Gốm"
            aria-controls="mascot-panel" aria-expanded={open} onClick={() => { unlockAudio(); setOpen(!open); }}><MascotAvatar/></button>}
        {open && <section id="mascot-panel" aria-labelledby="mascot-title" onKeyDown={e => { if (!full && e.key === 'Escape') close(); }}>
            <header><div><small>LÀNG GỐM BÁT TRÀNG</small><Title id="mascot-title">{full ? "Khám phá Bát Tràng" : "Bé Bình Gốm"}</Title></div>
                {full && <a href={config.explore}>← Về sảnh</a>}
                {!full && <button type="button" aria-label="Đóng" ref={closeButton} onClick={close}>×</button>}</header>
            {rankingOpen && question && <section className="mascot__ranks"><h3>Top 10 trên trình duyệt này</h3>
                {ranks.length ? <ol>{ranks.map(row => <li key={row.round}>{new Date(row.date).toLocaleString('vi-VN')} · <b>{row.score}/{row.total} điểm</b></li>)}</ol> : <p>Hoàn thành lượt chơi để ghi điểm đầu tiên.</p>}
            </section>}
            <div className="mascot__play">{full && question && <div className="mascot__pot-panel">{!result && <p className="mascot__pot-timer" role="timer">Câu {state.index + 1}/{questions.length} · Còn {seconds} giây — đồng hồ vẫn chạy khi chọn bình</p>}<PotJourney score={state.score + Number(!!result?.correct)} choices={state.potChoices || {}} onChoose={choosePot}/></div>}<aside className="mascot__companion"><div className="mascot__pet" onPointerEnter={event => { if (event.pointerType === 'mouse') setHovered(true); }} onPointerLeave={event => { if (event.pointerType === 'mouse') { setHovered(false); setInteraction(null); } }}><MascotAvatar key={mood + '-' + hint} mood={interaction ? (interaction.kind === 'head' ? 'petted' : 'touched') : mood}/><button type="button" className="mascot__pet-head" aria-label="Xoa đầu Bé Bình Gốm" onClick={() => interact('head')} /><button type="button" className="mascot__pet-body" aria-label="Chạm thân Bé Bình Gốm" onClick={() => interact('body')} /></div>
                    {full && <strong>Bé Bình Gốm</strong>}
                    <span className="mascot__pet-message" role="status">{companionMessage}</span>
                    {full && question && <div className="mascot__journey"><span>Hành trình khám phá</span><strong>{state.index + 1}<small> / {questions.length}</small></strong><progress aria-label="Tiến độ câu hỏi" max={questions.length} value={state.index + Number(!!result)}/><p>{result ? 'Xem lời giải rồi tiếp tục nhé!' : 'Mỗi câu hỏi là một câu chuyện về làng gốm.'}</p><div className="mascot__journey-stats"><span>Đã đúng <b>{state.score + Number(!!result?.correct)}</b></span><span>Gợi ý còn <b>{Math.max(0, visibleHints.length - hint)}</b></span></div></div>}
                    {hint > 0 && <HintBubble text={visibleHints[hint-1]} level={hint} total={visibleHints.length}/>}
                    {question && !result && hint < visibleHints.length && <button disabled={busy} onClick={() => setHint(hint + 1)}>Xin gợi ý</button>}
                </aside>
                {error && <p role="alert">{error}</p>}
                {!started ? <><p>Cùng Bé Bình Gốm khám phá làng nghề qua 10 câu đố. Mỗi câu có 30 giây và bốn gợi ý.</p><button onClick={() => { unlockAudio(); setStarted(true); }}>Bắt đầu khám phá</button></>
                : !questions ? error ? <button onClick={() => setRetry(retry + 1)}>Thử lại</button> : <p role="status">Đang tải câu hỏi…</p>
                : !questions.length ? <><p>Chưa có câu hỏi để chơi.</p><button onClick={() => setQuestions(null)}>Tải lại</button></>
                : !question ? <GameResult state={state} total={questions.length} full={full} onReturn={() => { if (full) { clearSavedRound(true); setStarted(false); setQuestions(null); setState(null); stateRef.current = null; setResult(null); setHint(0); setRankingOpen(false); } else { setRankingOpen(false); advance(true); } }}/>
                : <><div className="mascot__score"><span>Câu {state.index + 1}/{questions.length}</span><div className="mascot__score-actions"><ScoreBar score={state.score + Number(!!result?.correct)} total={questions.length}/><button type="button" className="mascot__audio-toggle" aria-pressed={audioEnabled} aria-label={audioEnabled ? 'Tắt nhạc nền và âm báo' : 'Bật nhạc nền và âm báo'} onClick={() => { unlockAudio(); setAudioEnabled(!audioEnabled); }}><span aria-hidden="true">{audioEnabled ? '🔊' : '🔇'}</span><span>Âm thanh {audioEnabled ? 'bật' : 'tắt'}</span></button><button type="button" className="mascot__ranking-toggle" aria-expanded={rankingOpen} onClick={() => setRankingOpen(!rankingOpen)}>Xếp hạng</button></div></div><div className="mascot__streak" aria-live="polite"><span>Chuỗi đúng: <b>{currentWins}</b></span><span>Chuỗi sai: <b>{currentLosses}</b></span><small>Hết giờ tính là sai.</small></div>
                    {!result && <div className={'mascot__timer' + (seconds <= 5 ? ' mascot__timer--urgent' : '')}><span>{seconds} giây</span><progress max="30" value={seconds}/></div>}
                    <div className="mascot__question" key={question.id}><QuestionCard question={question} onAnswer={answer} result={result} busy={busy || !!state.pendingAnswer || seconds === 0} round={state.round}/></div>
                    {error && !result && state.pendingAnswer && <button type="button" className="mascot__retry-answer" disabled={busy} onClick={() => answer(null, true)}>Gửi lại đáp án</button>}
                    {result && <div className={"mascot__feedback " + (result.correct ? "mascot__feedback--correct" : "mascot__feedback--wrong")} role="status"><strong>{result.selected === null ? 'Hết giờ!' : result.correct ? 'Chính xác!' : 'Chưa chính xác.'}</strong>
                        <p>{result.explanation}</p>{/^https?:\/\//i.test(result.source_url) && <a href={result.source_url} target="_blank" rel="noreferrer">Xem nguồn</a>}
                        <button onClick={() => advance()}>{state.index + 1 === questions.length ? 'Xem kết quả' : 'Câu tiếp theo'}</button></div>}
                </>}
            </div>
            {!full && <a href={config.explore}>Mở trang khám phá ↗</a>}
        </section>}
    </div>;
}
