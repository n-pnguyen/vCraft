export default function MascotAvatar({ mood = 'hello' }) {
    const happy = mood === 'correct';
    const thinking = mood === 'hint';
    return <svg className="mascot__avatar" viewBox="0 0 120 120" aria-hidden="true">
        <defs><radialGradient id="porcelain" cx=".32" cy=".24" r=".84">
            <stop stopColor="#fffaf0"/><stop offset=".65" stopColor="#f4dfb9"/><stop offset="1" stopColor="#bf936b"/>
        </radialGradient></defs>
        <g fill="url(#porcelain)" stroke="#977355" strokeWidth="1.6" strokeLinejoin="round">
            <path d="M30 67Q19 62 16 49Q13 45 10 48Q6 65 25 78M92 65Q108 68 108 80Q102 87 92 76"/>
            <ellipse cx="44" cy="105" rx="10" ry="5"/><ellipse cx="76" cy="105" rx="10" ry="5"/>
            <path d="M45 20Q48 30 38 36C4 57 18 95 40 102Q60 108 81 101C103 86 107 55 83 38Q72 31 75 20Z"/>
            <ellipse cx="60" cy="20" rx="19" ry="6"/><ellipse cx="60" cy="19" rx="13" ry="2.6" fill="#956649"/>
        </g>
        <g fill="none" stroke="#50799c" strokeWidth="2.5" strokeLinecap="round">
            <path d="M32 86Q43 79 55 85T84 84M38 92Q47 87 59 92T79 91M82 75Q93 65 84 48"/>
            <path d="M84 49Q74 45 80 34Q91 37 84 49ZM87 61Q88 52 96 53Q95 59 87 61Z" fill="#8daecc"/>
        </g>
        <g fill="#412e25" stroke="#412e25" strokeWidth="2.4" strokeLinecap="round">
            {happy ? <path d="M36 60q5-7 10 0m14 0q5-7 10 0" fill="none"/> :
                <><ellipse cx={thinking ? 44 : 41} cy="59" rx="3" ry="4"/><ellipse cx={thinking ? 68 : 65} cy="59" rx="3" ry="4"/></>}
            <path d={thinking ? 'M51 72q3-2 6 0' : 'M48 69q6 8 12 0'} fill="none"/>
        </g>
        <g fill="#dc9280"><ellipse cx="34" cy="68" rx="5" ry="2.7"/><ellipse cx="73" cy="68" rx="5" ry="2.7"/></g>
    </svg>;
}
