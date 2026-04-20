import React from 'react';
import { motion } from 'framer-motion';

type AirSafiLogoProps = {
    size?: number;
    animated?: boolean;
    className?: string;
    showIntro?: boolean;
};

const FLOW_1_A = 'M140 72C174 57 206 53 239 58C268 63 295 77 324 82C353 86 382 79 409 65';
const FLOW_1_B = 'M140 74C174 54 209 49 241 56C270 62 295 79 323 84C352 89 380 82 409 67';
const FLOW_2_A = 'M143 88C177 73 209 69 243 74C272 78 300 92 329 97C357 101 385 94 413 80';
const FLOW_2_B = 'M143 90C177 70 210 65 244 72C273 78 301 94 329 99C358 104 385 97 413 83';
const FLOW_3_A = 'M145 104C179 90 212 87 246 91C275 96 302 109 331 113C359 118 387 111 415 98';
const FLOW_3_B = 'M145 106C179 88 214 83 247 89C276 95 304 111 332 116C360 121 387 114 415 101';

const transition = { duration: 5.8, ease: 'easeInOut', repeat: Infinity, repeatType: 'mirror' as const };

export default function AirSafiLogo({
    size = 300,
    animated = true,
    className,
    showIntro = true,
}: AirSafiLogoProps) {
    return (
        <motion.div
            className={className}
            style={{ width: size, maxWidth: '100%', display: 'inline-block' }}
            initial={showIntro ? { opacity: 0, y: 8, scale: 0.96 } : false}
            animate={showIntro ? { opacity: 1, y: 0, scale: 1 } : undefined}
            transition={{ duration: 0.7, ease: 'easeOut' }}
            whileHover={animated ? { scale: 1.02, filter: 'drop-shadow(0 0 14px rgba(59,130,246,0.30))' } : undefined}
        >
            <svg viewBox="0 0 560 180" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="AirSafi logo">
                <defs>
                    <linearGradient id="airSafiGradient" x1="140" y1="46" x2="430" y2="124" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stopColor="#3B82F6" />
                        <stop offset="100%" stopColor="#22C55E" />
                    </linearGradient>
                    <filter id="airSafiGlow" x="-50%" y="-50%" width="200%" height="200%">
                        <feGaussianBlur stdDeviation="2.2" result="blur" />
                        <feMerge>
                            <feMergeNode in="blur" />
                            <feMergeNode in="SourceGraphic" />
                        </feMerge>
                    </filter>
                </defs>

                {/* Factory icon */}
                <g transform="translate(8 18)">
                    <path d="M14 112H138V58L108 72V47L74 62V40L14 58V112Z" fill="#1F2937" />
                    <rect x="24" y="30" width="16" height="30" rx="2.5" fill="#1F2937" />
                    <rect x="52" y="18" width="16" height="42" rx="2.5" fill="#1F2937" />
                    <rect x="80" y="26" width="16" height="34" rx="2.5" fill="#1F2937" />
                </g>

                {/* Animated airflow */}
                <g stroke="url(#airSafiGradient)" strokeWidth="5" strokeLinecap="round" fill="none" filter="url(#airSafiGlow)">
                    <motion.path
                        d={FLOW_1_A}
                        initial={animated ? { pathLength: 0 } : false}
                        animate={
                            animated
                                ? { d: [FLOW_1_A, FLOW_1_B, FLOW_1_A], pathLength: [0.85, 1, 0.85] }
                                : { d: FLOW_1_A, pathLength: 1 }
                        }
                        transition={animated ? transition : undefined}
                    />
                    <motion.path
                        d={FLOW_2_A}
                        opacity={0.9}
                        initial={animated ? { pathLength: 0 } : false}
                        animate={
                            animated
                                ? { d: [FLOW_2_A, FLOW_2_B, FLOW_2_A], pathLength: [0.82, 1, 0.82] }
                                : { d: FLOW_2_A, pathLength: 1 }
                        }
                        transition={animated ? { ...transition, duration: 6.2 } : undefined}
                    />
                    <motion.path
                        d={FLOW_3_A}
                        opacity={0.72}
                        initial={animated ? { pathLength: 0 } : false}
                        animate={
                            animated
                                ? { d: [FLOW_3_A, FLOW_3_B, FLOW_3_A], pathLength: [0.8, 1, 0.8] }
                                : { d: FLOW_3_A, pathLength: 1 }
                        }
                        transition={animated ? { ...transition, duration: 6.8 } : undefined}
                    />
                </g>

                {/* Wordmark appears from flow */}
                <motion.g
                    initial={animated ? { opacity: 0.7, x: -3 } : false}
                    animate={animated ? { opacity: [0.75, 1, 0.75], x: [-2, 0, -2] } : undefined}
                    transition={animated ? { duration: 5, ease: 'easeInOut', repeat: Infinity } : undefined}
                    style={{ transformOrigin: '420px 100px' }}
                >
                    <text
                        x="420"
                        y="104"
                        fontFamily="Outfit, Inter, Arial, sans-serif"
                        fontSize="50"
                        fontWeight="800"
                        fill="url(#airSafiGradient)"
                        letterSpacing="0.3"
                    >
                        AirSafi
                    </text>
                </motion.g>

                {/* Wind particles */}
                {animated && (
                    <g>
                        {[0, 1, 2, 3, 4, 5].map((i) => (
                            <motion.circle
                                // eslint-disable-next-line react/no-array-index-key
                                key={i}
                                cx={160 + i * 38}
                                cy={74 + (i % 3) * 12}
                                r={i % 2 === 0 ? 1.7 : 1.2}
                                fill={i % 2 === 0 ? '#3B82F6' : '#22C55E'}
                                initial={{ opacity: 0, x: -14 }}
                                animate={{ opacity: [0, 0.85, 0], x: [0, 52, 104] }}
                                transition={{
                                    duration: 3.2,
                                    ease: 'easeInOut',
                                    repeat: Infinity,
                                    delay: i * 0.35,
                                }}
                            />
                        ))}
                    </g>
                )}
            </svg>
        </motion.div>
    );
}

export function AirSafiLogoLoading({ size = 92 }: { size?: number }) {
    return (
        <motion.div
            style={{ width: size, height: size, display: 'inline-flex', alignItems: 'center', justifyContent: 'center' }}
            animate={{ rotate: 360 }}
            transition={{ duration: 2.8, ease: 'linear', repeat: Infinity }}
            aria-label="AirSafi logo loading"
        >
            <svg viewBox="0 0 120 120" width={size} height={size} fill="none">
                <defs>
                    <linearGradient id="airSafiSpinner" x1="16" y1="16" x2="104" y2="104">
                        <stop offset="0%" stopColor="#3B82F6" />
                        <stop offset="100%" stopColor="#22C55E" />
                    </linearGradient>
                </defs>
                <circle cx="60" cy="60" r="44" stroke="url(#airSafiSpinner)" strokeWidth="8" strokeLinecap="round" strokeDasharray="210 90" />
                <motion.circle
                    cx="60"
                    cy="16"
                    r="5"
                    fill="#22C55E"
                    animate={{ scale: [1, 1.25, 1] }}
                    transition={{ duration: 1.1, repeat: Infinity, ease: 'easeInOut' }}
                />
            </svg>
        </motion.div>
    );
}
