import './bootstrap';

// import ReactDOM from 'react-dom/client';
import React from 'react';
import { Composition, registerRoot } from 'remotion'
import {BdsVideo} from "./Remotion/BdsVideo";

const RemotionRoot = () => {
  return (
    <>
      <Composition
        id="bdsVideo"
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