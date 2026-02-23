'use client';

import { useState } from 'react';

type ToolImageProps = {
  src: string | null | undefined;
  alt: string;
  size?: 'card' | 'detail';
  className?: string;
};

const GRADIENT_COLORS = [
  'from-indigo-500 to-purple-600',
  'from-cyan-500 to-blue-600',
  'from-emerald-500 to-teal-600',
  'from-amber-500 to-orange-600',
  'from-rose-500 to-pink-600',
];

function getPlaceholderColor(name: string): string {
  const hash = name.split('').reduce((acc, char) => acc + char.charCodeAt(0), 0);
  return GRADIENT_COLORS[hash % GRADIENT_COLORS.length];
}

function PlaceholderImage({ name, size }: { name: string; size: 'card' | 'detail' }) {
  const gradient = getPlaceholderColor(name);
  const iconSize = size === 'card' ? 'w-12 h-12' : 'w-20 h-20';

  return (
    <div
      className={`w-full h-full flex flex-col items-center justify-center bg-gradient-to-br ${gradient} ${size === 'detail' ? 'rounded-xl border border-white/20 shadow-inner' : ''}`}
    >
      <svg
        className={`${iconSize} text-white/90`}
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          strokeWidth={1.5}
          d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
        />
      </svg>
      <span
        className="mt-2 text-white/95 font-bold text-center px-3 line-clamp-2 max-w-full"
        style={{ fontSize: size === 'card' ? '0.7rem' : '0.9rem' }}
      >
        {name}
      </span>
    </div>
  );
}

export function ToolImage({ src, alt, size = 'card', className = '' }: ToolImageProps) {
  const [error, setError] = useState(false);
  const hasValidImage = src && !error;

  const isDetail = size === 'detail';

  const wrapperClass = isDetail
    ? 'flex justify-center items-center h-[250px] w-full bg-white rounded-xl overflow-hidden'
    : 'aspect-video w-full overflow-hidden bg-slate-100';

  const innerClass = isDetail
    ? 'w-full h-full flex items-center justify-center overflow-hidden'
    : 'w-full h-full flex items-center justify-center overflow-hidden';

  const imgClass = isDetail ? 'w-full h-full object-contain' : 'w-full h-full object-cover';
  const imgStyle = isDetail ? { objectFit: 'contain' as const } : { objectFit: 'cover' as const };

  return (
    <div className={`${wrapperClass} ${className}`}>
      <div className={innerClass}>
        {hasValidImage ? (
          <img
            src={src}
            alt={alt}
            className={imgClass}
            style={imgStyle}
            loading="lazy"
            decoding="async"
            onError={() => setError(true)}
          />
        ) : (
          <PlaceholderImage name={alt} size={size} />
        )}
      </div>
    </div>
  );
}
