import { useState } from 'react';
import { AbsoluteFill, Img } from 'remotion'
import styles from './styles.module.css'




export const BdsVideo = () => {

    const frame = useCurrentFrame()

    const { fps } = useVideoConfig()
    const seconds = frame / fps
    // used to create wave like repitation 
    const rotation = 5 * Math.sin(seconds * ONE_REPETITION)

    const wiggling = `translateX(${Math.sin(frame)}px)`

    const rocking = `rotate(${rotation}deg)`

    return (
        <div
            style={{
                width: '100%',
                height: '100%',
                display: 'flex',
                justifyContent: 'center',
                alignItems: 'center',
                fontSize: 64,
                transform: `translateX(${Math.sin(frame)}px)`,
                transform: `${wiggling} ${rocking}`
            }}
        >
            Hello, Chidiebere 🌊 👋.
        </div>
    );


}

