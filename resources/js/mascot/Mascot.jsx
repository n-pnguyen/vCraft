import { useEffect, useRef, useState } from 'react';
import MascotAvatar from './MascotAvatar';

import { unlockAudio, startMusic, playFeedback } from './audio';

const duration = 30000;
function newRound(ids) {
    return { ids, index: 0, score: 0, expired: 0, round: crypto.randomUUID?.() ?? String(Date.now()), deadline: Date.now() + duration };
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
function readSavedRound() {
    try {
        const raw = document.cookie.split('; ').find(row => row.startsWith('vc_mascot='));
        return raw ? JSON.parse(decodeURIComponent(raw.slice(10))) : null;
    } catch { return null; }
}

function GameLobby({ ranks, onStart }) {
    const saved = readSavedRound();
    const count = saved?.ids?.split?.('.').length || 10;
    const resume = Number.isInteger(saved?.index) && saved.index >= 0 && saved.index < count;
    return <div className="game-lobby">
        <section className="game-lobby__hero">
            <div className="game-lobby__portrait"><MascotAvatar mood="hello"/></div>
            <div className="game-lobby__copy">
                <p className="game-lobby__label">Trò chơi làng nghề</p>
                <h1>Khám phá<br/><em>Bát Tràng</em></h1>
                <p>Từ đất sét đến lớp men cuối cùng, bạn biết bao nhiêu về nghề gốm?</p>
                <div className="game-lobby__rules"><span>10 câu hỏi</span><span>30 giây mỗi câu</span></div>
                <button onClick={onStart}><span aria-hidden="true">▶</span> {resume ? `Tiếp tục câu ${saved.index + 1}/${count}` : 'Bắt đầu chơi'}</button>
            </div>
        </section>
        <aside className="game-lobby__side">
            <div className="game-lobby__guide"><MascotAvatar/><div><small>Bạn đồng hành</small><h2>Bé Bình Gốm</h2></div></div>
            <div className="game-lobby__best"><span>Điểm cao nhất</span><strong>{ranks.length ? ranks[0].score + '/' + ranks[0].total : '—'}</strong></div>
            <h3>Bảng xếp hạng</h3><small>Top 10 trên thiết bị này</small>
            {ranks.length ? <ol>{ranks.map(row => <li key={row.round}>{new Date(row.date).toLocaleDateString('vi-VN')} <b>{row.score}/{row.total}</b></li>)}</ol>
                : <p>Hoàn thành lượt chơi đầu tiên để ghi điểm.</p>}
        </aside>
    </div>;
}

function progress(questions) {
    const ids = questions.map(q => q.id).join('.');
    const fresh = newRound(ids);
    try {
        const saved = readSavedRound();
        if (saved?.ids === ids && Number.isInteger(saved.index) && saved.index >= 0 && saved.index <= questions.length &&
            Number.isInteger(saved.score) && saved.score >= 0 && saved.score <= saved.index) return { ...fresh, ...saved };
    } catch { /* Lượt chơi mới khi cookie hết hạn hoặc sai định dạng. */ }
    return fresh;
}
function save(state) {
    document.cookie = 'vc_mascot=' + encodeURIComponent(JSON.stringify(state)) +
        '; Max-Age=604800; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
}

function HintBubble({ text, level, total }) {
    return <p className="mascot__hint" role="status"><strong>Gợi ý {level}/{total}</strong> · {text}</p>;
}
function ScoreBar({ score, total }) {
    return <span>Điểm {score}/{total}</span>;
}
function QuestionCard({ question, onAnswer, result, busy }) {
    return <><h3>{question.question}</h3><div className="mascot__options">{question.options.map((option, index) =>
        <button type="button" key={index} disabled={busy || !!result} onClick={() => onAnswer(index)}
            className={result?.correct_index === index ? 'mascot__option--correct' : result?.selected === index ? 'mascot__option--wrong' : ''}>
            <b>{'ABCD'[index]}</b> {option}
            {result?.correct_index === index && <small>✓ Đáp án đúng</small>}
            {!result?.correct && result?.selected === index && <small>✕ Bạn đã chọn</small>}
        </button>)}</div></>;
}

export default function Mascot({ config }) {
    const full = config.full === '1';
    const [open, setOpen] = useState(full);
    const [started, setStarted] = useState(!full);
    const [questions, setQuestions] = useState(null);
    const [state, setState] = useState(null);
    const [hint, setHint] = useState(0);
    const [result, setResult] = useState(null);
    const [busy, setBusy] = useState(false);
    const [error, setError] = useState('');
    const [retry, setRetry] = useState(0);
    const [seconds, setSeconds] = useState(30);
    const [music, setMusic] = useState(false);
    const [sound, setSound] = useState(true);
    const [ranks, setRanks] = useState(readRanks);
    const [rankingOpen, setRankingOpen] = useState(false);
    const lock = useRef(false);
    const trigger = useRef(null);
    const closeButton = useRef(null);
    useEffect(() => {
        if (!open || !started || questions !== null) return;
        const abort = new AbortController();
        setError('');
        fetch(config.list, { signal: abort.signal, headers: { Accept: 'application/json' } })
            .then(async response => {
                if (!response.ok) throw new Error();
                const { data } = await response.json();
                if (!abort.signal.aborted) { const restored = progress(data);
                    if (full && restored.index === data.length) Object.assign(restored, newRound(restored.ids), {feedback: null});
                    save(restored); setState(restored); setResult(restored.feedback ?? null); setQuestions(data); }
            }).catch(e => { if (e.name !== 'AbortError') setError('Chưa tải được câu hỏi.'); });
        return () => abort.abort();
    }, [open, started, questions, retry, config.list]);

    function close() { setOpen(false); trigger.current?.focus(); }
    useEffect(() => { if (open && !full) closeButton.current?.focus(); }, [open, full]);
    const question = questions?.[state?.index];
    useEffect(() => {
        if (music && open && question && !result) return startMusic();
    }, [music, open, question, result]);
    useEffect(() => {
        if (!question || result) return;
        const update = () => setSeconds(Math.max(0, Math.ceil((state.deadline - Date.now()) / 1000)));
        update();
        const timer = setInterval(update, 200);
        return () => clearInterval(timer);
    }, [question, state?.deadline, result]);
    useEffect(() => {
        if (question && !result && !busy && !error && seconds === 0 && Date.now() >= state.deadline) answer(null);
    }, [question, result, busy, error, seconds]);
    async function answer(index) {
        if (lock.current || result || !question) return;
        if (Date.now() >= state.deadline) index = null;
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
            save({ ...state, feedback });
            if (sound && open) playFeedback(feedback.correct);
        } catch { setError('Chưa kiểm tra được đáp án. Bạn hãy chọn lại.'); }
        finally { lock.current = false; setBusy(false); }
    }
    function advance(restart = false) {
        const next = restart ? newRound(state.ids) : {
            ...state, index: state.index + 1, score: state.score + Number(result.correct),
            expired: state.expired + Number(result.selected === null), feedback: null, deadline: Date.now() + duration
        };
        if (next.index === questions.length) { setRanks(recordRound(next, questions.length)); setRankingOpen(true); }
        setSeconds(30);
        if (restart) setRankingOpen(false);
        setState(next); save(next); setHint(0); setResult(null); setError('');
    }
    if (full && !started) return <GameLobby ranks={ranks} onStart={() => { unlockAudio(); setStarted(true); }}/>;
    const rankIndex = ranks.findIndex(row => row.round === state?.round);
    const Title = full ? 'h1' : 'h2';
    const mood = result ? (result.correct ? 'correct' : 'encourage') : (hint ? 'hint' : 'hello');
    return <div className={'mascot ' + (full ? 'mascot--full' : 'mascot--widget')}>
        {!full && <button ref={trigger} className="mascot__trigger" aria-label="Khám phá cùng Bé Bình Gốm"
            aria-controls="mascot-panel" aria-expanded={open} onClick={() => { unlockAudio(); setOpen(!open); }}><MascotAvatar/></button>}
        {open && <section id="mascot-panel" aria-labelledby="mascot-title" onKeyDown={e => { if (!full && e.key === 'Escape') close(); }}>
            <header><div><small>LÀNG GỐM BÁT TRÀNG</small><Title id="mascot-title">{full ? "Khám phá Bát Tràng" : "Bé Bình Gốm"}</Title></div>
                {full && <a href={config.explore}>← Về sảnh</a>}
                {!full && <button type="button" aria-label="Đóng" ref={closeButton} onClick={close}>×</button>}</header>
            <div className="mascot__tools">
                <button aria-pressed={music} onClick={() => { unlockAudio(); setMusic(!music); }}>Nhạc nền {music ? 'bật' : 'tắt'}</button>
                <button aria-pressed={sound} onClick={() => { unlockAudio(); setSound(!sound); }}>Âm báo {sound ? 'bật' : 'tắt'}</button>
                <button aria-expanded={rankingOpen} onClick={() => setRankingOpen(!rankingOpen)}>Xếp hạng</button>
            </div>
            {rankingOpen && <section className="mascot__ranks"><h3>Top 10 trên trình duyệt này</h3>
                {ranks.length ? <ol>{ranks.map(row => <li key={row.round}>{new Date(row.date).toLocaleString('vi-VN')} · <b>{row.score}/{row.total} điểm</b></li>)}</ol> : <p>Hoàn thành lượt chơi để ghi điểm đầu tiên.</p>}
            </section>}
            <div className="mascot__play"><aside className="mascot__companion"><MascotAvatar key={mood + '-' + hint} mood={mood}/>
                    {full && <strong>Bé Bình Gốm</strong>}
                    {hint > 0 && <HintBubble text={question?.hints[hint-1]} level={hint} total={question?.hints.length}/>}
                    {question && !result && hint < question.hints.length && <button disabled={busy} onClick={() => setHint(hint + 1)}>Xin gợi ý</button>}
                </aside>
                {error && <p role="alert">{error}</p>}
                {!started ? <><p>Cùng Bé Bình Gốm khám phá làng nghề qua 10 câu đố. Mỗi câu có 30 giây và bốn gợi ý.</p><button onClick={() => { unlockAudio(); setStarted(true); }}>Bắt đầu khám phá</button></>
                : !questions ? error ? <button onClick={() => setRetry(retry + 1)}>Thử lại</button> : <p role="status">Đang tải câu hỏi…</p>
                : !questions.length ? <><p>Chưa có câu hỏi để chơi.</p><button onClick={() => setQuestions(null)}>Tải lại</button></>
                : !question ? <><h3>Hoàn thành lượt chơi!</h3>{rankIndex >= 0 && <strong>Hạng {rankIndex + 1} trên thiết bị này</strong>}<p>{state.score} đúng · {state.index - state.score - state.expired} sai · {state.expired} hết giờ</p><ScoreBar score={state.score} total={questions.length}/><button onClick={() => advance(true)}>Chơi lại</button></>
                : <><div className="mascot__score">Câu {state.index + 1}/{questions.length} <ScoreBar score={state.score + Number(!!result?.correct)} total={questions.length}/></div>
                    {!result && <div className={'mascot__timer' + (seconds <= 5 ? ' mascot__timer--urgent' : '')}><span>{seconds} giây</span><progress max="30" value={seconds}/></div>}
                    <div className="mascot__question" key={question.id}><QuestionCard question={question} onAnswer={answer} result={result} busy={busy || seconds === 0}/></div>
                    {error && !result && seconds === 0 && <button onClick={() => answer(null)}>Tải lời giải</button>}
                    {result && <div className={"mascot__feedback " + (result.correct ? "mascot__feedback--correct" : "mascot__feedback--wrong")} role="status"><strong>{result.selected === null ? 'Hết giờ!' : result.correct ? 'Chính xác!' : 'Chưa chính xác.'}</strong>
                        <p>{result.explanation}</p>{/^https?:\/\//i.test(result.source_url) && <a href={result.source_url} target="_blank" rel="noreferrer">Xem nguồn</a>}
                        <button onClick={() => advance()}>{state.index + 1 === questions.length ? 'Xem kết quả' : 'Câu tiếp theo'}</button></div>}
                </>}
            </div>
            {!full && <a href={config.explore}>Mở trang khám phá ↗</a>}
        </section>}
    </div>;
}
