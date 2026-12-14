import { createRoot } from 'react-dom/client';
import Mascot from './Mascot';
import '../../css/pages/mascot.css';

const element = document.getElementById('mascot-root');
if (element) createRoot(element).render(<Mascot config={element.dataset} />);
