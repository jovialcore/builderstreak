import './bootstrap';

// import ReactDOM from 'react-dom/client';
import {BdsVideo} from "./Remotion/BdsVideo";
import { Composition, registerRoot } from 'remotion'
import React from 'react';


const RemotionRoot = () => {
  return (
    <>
      <Composition
        id="Empty"
        component={BdsVideo}
        durationInFrames={60}
        fps={30}
        width={1280}
        height={720}
      />
    </>
  )
}

registerRoot(RemotionRoot)









// const root = document.getElementById('app');

// ReactDOM.createRoot(root).render(
//   <BdsVideo />
// );
// }