import './bootstrap';

import ReactDOM from 'react-dom/client';
import BdsVideo from "./Remotion/BdsVideo";


// if (document.getElementById('app')) {
// ReactDOM.createRoot(document.getElementById('app')).render(
//   <BdsVideo />
// );

const root = document.getElementById('app');

ReactDOM.createRoot(root).render(
  <BdsVideo />
);
// }