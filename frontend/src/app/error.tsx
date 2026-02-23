'use client';

import { useEffect } from 'react';

export default function Error({
  error,
  reset,
}: {
  error: Error & { digest?: string };
  reset: () => void;
}) {
  useEffect(() => {
    console.error(error);
  }, [error]);

  return (
    <main className="min-h-screen flex flex-col items-center justify-center bg-slate-900 text-white p-4">
      <div className="text-center space-y-6">
        <h1 className="text-4xl font-bold">Нещо се обърка</h1>
        <p className="text-xl text-slate-400">Възникна грешка. Моля, опитайте отново.</p>
        <button
          onClick={() => reset()}
          className="inline-block px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition-colors"
        >
          Опитай отново
        </button>
      </div>
    </main>
  );
}
