// Đảo React cho widget linh thú. Chỉ gắn khi trang có phần tử #mascot-root.
import { createRoot } from 'react-dom/client';

function Mascot() {
  return null; // TODO: dựng widget linh thú
}

const el = document.getElementById('mascot-root');
if (el) {
  createRoot(el).render(<Mascot />);
}
