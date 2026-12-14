import { useEffect, useRef, useState } from 'react';
import MascotAvatar from './MascotAvatar';

function progress(questions) {
    const ids = questions.map(q => q.id).join('.');
    const fresh = { ids, index: 0, score: 0 };
    try {
        const raw = document.cookie.split('; ').find(row => row.startsWith('vc_mascot='));
        const saved = JSON.parse(decodeURIComponent(raw?.slice(10)));
        if (saved.ids === ids && Number.isInteger(saved.index) && saved.index >= 0 && saved.index <= questions.length &&
            Number.isInteger(saved.score) && saved.score >= 0 && saved.score <= saved.index) return saved;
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
            className={result?.correct_index === index ? 'mascot__option--correct' : ''}>
            <b>{'ABCD'[index]}</b> {option}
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
                if (!abort.signal.aborted) { setState(progress(data)); setQuestions(data); }
            }).catch(e => { if (e.name !== 'AbortError') setError('Chưa tải được câu hỏi.'); });
        return () => abort.abort();
    }, [open, started, questions, retry, config.list]);

    function close() { setOpen(false); trigger.current?.focus(); }
    useEffect(() => { if (open && !full) closeButton.current?.focus(); }, [open, full]);
    const question = questions?.[state?.index];
    async function answer(index) {
        if (lock.current || result || !question) return;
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
            setResult(feedback);
            save({ ...state, index: state.index + 1, score: state.score + Number(feedback.correct) });
        } catch { setError('Chưa kiểm tra được đáp án. Bạn hãy chọn lại.'); }
        finally { lock.current = false; setBusy(false); }
    }
    function advance(restart = false) {
        const next = { ...state, index: restart ? 0 : state.index + 1, score: restart ? 0 : state.score + Number(result.correct) };
        setState(next); save(next); setHint(0); setResult(null); setError('');
    }
    const Title = full ? 'h1' : 'h2';
    const mood = result ? (result.correct ? 'correct' : 'encourage') : (hint ? 'hint' : 'hello');
    return <div className={'mascot ' + (full ? 'mascot--full' : 'mascot--widget')}>
        {!full && <button ref={trigger} className="mascot__trigger" aria-label="Khám phá cùng Bé Bình Gốm"
            aria-controls="mascot-panel" aria-expanded={open} onClick={() => setOpen(!open)}><MascotAvatar/></button>}
        {open && <section id="mascot-panel" aria-labelledby="mascot-title" onKeyDown={e => { if (!full && e.key === 'Escape') close(); }}>
            <header><div><small>LÀNG GỐM BÁT TRÀNG</small><Title id="mascot-title">Bé Bình Gốm</Title></div>
                {!full && <button type="button" aria-label="Đóng" ref={closeButton} onClick={close}>×</button>}</header>
            <div className="mascot__play"><MascotAvatar key={mood + '-' + hint} mood={mood}/>
                {error && <p role="alert">{error}</p>}
                {!started ? <><p>Cùng Bé Bình Gốm khám phá làng nghề qua 10 câu đố. Mỗi câu có bốn gợi ý.</p><button onClick={() => setStarted(true)}>Bắt đầu khám phá</button></>
                : !questions ? error ? <button onClick={() => setRetry(retry + 1)}>Thử lại</button> : <p role="status">Đang tải câu hỏi…</p>
                : !questions.length ? <><p>Chưa có câu hỏi để chơi.</p><button onClick={() => setQuestions(null)}>Tải lại</button></>
                : !question ? <><h3>Hoàn thành lượt chơi!</h3><ScoreBar score={state.score} total={questions.length}/><button onClick={() => advance(true)}>Chơi lại</button></>
                : <><div className="mascot__score">Câu {state.index + 1}/{questions.length} <ScoreBar score={state.score + Number(!!result?.correct)} total={questions.length}/></div>
                    <QuestionCard question={question} onAnswer={answer} result={result} busy={busy}/>
                    {hint > 0 && <HintBubble text={question.hints[hint-1]} level={hint} total={question.hints.length}/>}
                    {!result && hint < question.hints.length && <button disabled={busy} onClick={() => setHint(hint + 1)}>Xin gợi ý</button>}
                    {result && <div role="status"><strong>{result.correct ? 'Chính xác!' : 'Đáp án đúng: ' + question.options[result.correct_index]}</strong>
                        <p>{result.explanation}</p>{/^https?:\/\//i.test(result.source_url) && <a href={result.source_url} target="_blank" rel="noreferrer">Xem nguồn</a>}
                        <button onClick={() => advance()}>{state.index + 1 === questions.length ? 'Xem kết quả' : 'Câu tiếp theo'}</button></div>}
                </>}
            </div>
            {!full && <a href={config.explore}>Mở trang khám phá ↗</a>}
        </section>}
    </div>;
}
