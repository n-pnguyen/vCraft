export default function MascotAvatar({ mood = 'hello' }) {
    return <span aria-hidden="true" className={'mascot__avatar mascot__avatar--' + mood} />;
}
