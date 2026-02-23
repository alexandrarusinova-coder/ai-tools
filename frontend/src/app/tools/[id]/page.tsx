'use client';

import { useEffect, useState, useCallback } from 'react';
import Link from 'next/link';

import { getToken, setToken } from '@/lib/auth';
import { ToolImage } from '@/components/ToolImage';

type Category = { id: number; name: string };
type Role = { id: number; name: string };
type Tag = { id: number; name: string };
type User = { id: number; name: string };
type Comment = {
  id: number;
  body: string;
  rating: number;
  created_at: string;
  user: User;
};
type Tool = {
  id: number;
  name: string;
  link: string;
  image_url?: string | null;
  documentation_link?: string | null;
  description: string;
  how_to_use: string;
  real_examples?: string | null;
  categories: Category[];
  roles: Role[];
  tags?: Tag[];
  comments: Comment[];
  comments_count: number;
  average_rating: number | null;
};

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8201/api';
const BACKEND_URL = process.env.NEXT_PUBLIC_BACKEND_URL || 'http://localhost:8201';

const StarIcon = ({ filled, size = 'md' }: { filled: boolean; size?: 'sm' | 'md' }) => {
  const sz = size === 'sm' ? 'w-5 h-5' : 'w-8 h-8';
  const colorClass = filled ? 'text-yellow-500' : 'text-slate-300';
  return (
    <svg className={`${sz} ${colorClass}`} fill="currentColor" viewBox="0 0 20 20">
      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
    </svg>
  );
};

function StarRating({
  value,
  onChange,
  readonly,
  size = 'md',
}: {
  value: number;
  onChange?: (v: number) => void;
  readonly?: boolean;
  size?: 'sm' | 'md';
}) {
  const [hover, setHover] = useState(0);
  const displayValue = readonly ? value : hover || value;

  return (
    <div className="flex items-center gap-1">
      {[1, 2, 3, 4, 5].map((star) => (
        <button
          key={star}
          type="button"
          disabled={readonly}
          onClick={() => onChange?.(star)}
          onMouseEnter={() => !readonly && setHover(star)}
          onMouseLeave={() => !readonly && setHover(0)}
          className={`transition-transform duration-150 ${readonly ? 'cursor-default' : 'cursor-pointer hover:scale-110'}`}
        >
          <StarIcon filled={star <= displayValue} size={size} />
        </button>
      ))}
    </div>
  );
}

function LoginForm({ onSuccess }: { onSuccess: () => void }) {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setError(null);
    try {
      const res = await fetch(`${API_URL}/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'Невалидни данни за вход.');
      setToken(data.token);
      onSuccess();
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Грешка при вход.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <form onSubmit={handleSubmit} className="space-y-4 max-w-sm">
      <p className="text-slate-600 mb-4">Влезте за да оставите коментар и оценка:</p>
      <div>
        <label className="block text-sm font-semibold text-slate-700 mb-1">Email</label>
        <input
          type="email"
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          required
          className="w-full px-4 py-2 rounded-lg border border-slate-300 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        />
      </div>
      <div>
        <label className="block text-sm font-semibold text-slate-700 mb-1">Парола</label>
        <input
          type="password"
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          required
          className="w-full px-4 py-2 rounded-lg border border-slate-300 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        />
      </div>
      {error && <p className="text-red-600 text-sm">{error}</p>}
      <button
        type="submit"
        disabled={loading}
        className="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white font-semibold rounded-xl transition-colors"
      >
        {loading ? 'Вход...' : 'Влизане'}
      </button>
      <p className="text-sm text-slate-500">
        Нямате акаунт?{' '}
        <a href={`${BACKEND_URL}/register`} className="text-indigo-600 hover:underline">Регистрация</a>
      </p>
    </form>
  );
}

function formatDate(s: string) {
  return new Date(s).toLocaleDateString('bg-BG', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
}

export default function ToolDetailPage({ params }: { params: Promise<{ id: string }> }) {
  const [tool, setTool] = useState<Tool | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [id, setId] = useState<string | null>(null);

  useEffect(() => {
    params.then((p) => setId(p.id));
  }, [params]);

  const fetchTool = useCallback(() => {
    if (!id) return;
    setLoading(true);
    fetch(`${API_URL}/tools/${id}`)
      .then((res) => {
        if (!res.ok) throw new Error('Инструментът не е намерен.');
        return res.json();
      })
      .then((data) => {
        setTool(data);
        setError(null);
      })
      .catch((err) => setError(err.message))
      .finally(() => setLoading(false));
  }, [id]);

  useEffect(() => {
    fetchTool();
  }, [fetchTool]);

  if (loading || !id) {
    return (
      <main className="min-h-screen bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-white">
        <div className="max-w-2xl mx-auto px-4 py-12">
          <div className="text-center py-16">
            <div className="inline-block w-10 h-10 border-2 border-blue-500 border-t-transparent rounded-full animate-spin" />
            <p className="text-slate-400 mt-4">Зареждане...</p>
          </div>
        </div>
      </main>
    );
  }

  if (error || !tool) {
    return (
      <main className="min-h-screen bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-white">
        <div className="max-w-2xl mx-auto px-4 py-12">
          <div className="text-center py-16 text-red-300">{error || 'Инструментът не е намерен.'}</div>
          <div className="text-center">
            <Link href="/" className="text-blue-400 hover:underline">← Обратно към каталога</Link>
          </div>
        </div>
      </main>
    );
  }

  return (
    <main className="min-h-screen bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-white">
      <div className="max-w-2xl mx-auto px-4 py-12">
        <Link href="/" className="inline-block text-blue-400 hover:text-blue-300 mb-6">← Обратно към каталога</Link>

        <article className="bg-white rounded-2xl overflow-hidden mb-8 border border-slate-200/60 shadow-sm">
          <div className="p-6">
            <div className="rounded-xl shadow-sm border border-slate-200/50 overflow-hidden bg-white">
              <ToolImage src={tool.image_url} alt={tool.name} size="detail" />
            </div>
          </div>
          <div className="px-6 pb-8 text-slate-900">
            <h1 className="text-2xl font-bold mb-4 flex flex-wrap items-center gap-3">
              <span>{tool.name}</span>
              <span className="flex items-center gap-2 text-slate-600 font-normal text-base">
                <StarRating value={Math.round(tool.average_rating ?? 0)} readonly size="sm" />
                <span className="text-slate-500">
                  {tool.average_rating != null ? Number(tool.average_rating).toFixed(1) : '–'}
                </span>
                <span className="text-slate-400 text-sm">·</span>
                <span className="text-slate-500 text-sm">{(tool.comments_count ?? 0)} коментара</span>
              </span>
            </h1>
            <p className="text-slate-600 mb-4">{tool.description}</p>
            <div className="flex flex-wrap gap-2 mb-4">
              {tool.categories?.map((c) => (
                <span key={c.id} className="px-2.5 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700">{c.name}</span>
              ))}
              {tool.roles?.map((r) => (
                <span key={r.id} className="px-2.5 py-1 text-xs font-semibold rounded-full bg-cyan-100 text-cyan-700">{r.name}</span>
              ))}
              {tool.tags?.map((t) => (
                <span key={t.id} className="px-2 py-0.5 text-xs rounded-full bg-slate-100 text-slate-600">{t.name}</span>
              ))}
            </div>
            <div className="space-y-4 mb-6">
              <div>
                <h3 className="font-semibold text-slate-800 mb-1">Как се използва</h3>
                <p className="text-slate-600 whitespace-pre-wrap">{tool.how_to_use}</p>
              </div>
              {tool.real_examples && (
                <div>
                  <h3 className="font-semibold text-slate-800 mb-1">Реални примери</h3>
                  <p className="text-slate-600 whitespace-pre-wrap">{tool.real_examples}</p>
                </div>
              )}
            </div>
            <div className="flex gap-4 pt-6 border-t border-slate-200 mt-6">
              <a href={tool.link} target="_blank" rel="noopener noreferrer" className="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-colors">
                Отвори сайта ↗
              </a>
              {tool.documentation_link && (
                <a href={tool.documentation_link} target="_blank" rel="noopener noreferrer" className="text-slate-600 hover:text-indigo-600 font-medium">
                  Документация
                </a>
              )}
            </div>
          </div>
        </article>

        <section className="bg-white rounded-2xl overflow-hidden p-6 text-slate-900 border border-slate-200/60 shadow-sm">
          <h2 className="text-xl font-bold mb-6">Коментари и оценки</h2>
          <CommentsSection toolId={tool.id} comments={tool.comments} onCommentAdded={fetchTool} />
        </section>
      </div>
    </main>
  );
}

function CommentsSection({ toolId, comments, onCommentAdded }: { toolId: number; comments: Comment[]; onCommentAdded: () => void }) {
  const [body, setBody] = useState('');
  const [rating, setRating] = useState(0);
  const [submitting, setSubmitting] = useState(false);
  const [msg, setMsg] = useState<{ type: 'ok' | 'err'; text: string } | null>(null);
  const [token, setTokenState] = useState<string | null>(null);

  const refreshToken = useCallback(() => setTokenState(getToken()), []);

  useEffect(() => {
    refreshToken();
  }, [refreshToken]);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!token || rating < 1) {
      setMsg({ type: 'err', text: 'Моля изберете рейтинг (1–5 звезди). Текстът е по избор.' });
      return;
    }
    setSubmitting(true);
    setMsg(null);
    try {
      const res = await fetch(`${API_URL}/tools/${toolId}/comments`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({ body: body.trim() || undefined, rating }),
      });
      if (!res.ok) {
        const data = await res.json().catch(() => ({}));
        throw new Error(data.message || 'Грешка при изпращане.');
      }
      setBody('');
      setRating(0);
      setMsg({ type: 'ok', text: 'Коментарът е добавен успешно!' });
      onCommentAdded();
    } catch (err) {
      setMsg({ type: 'err', text: err instanceof Error ? err.message : 'Грешка при изпращане.' });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <div className="space-y-6">
      {comments.length === 0 && !token && (
        <p className="text-slate-500">Все още няма коментари. Влезте, за да добавите първия коментар.</p>
      )}

      {comments.length > 0 && (
        <ul className="space-y-4">
          {comments.map((c) => (
            <li key={c.id} className="p-4 rounded-xl bg-slate-50 border border-slate-200">
              <div className="flex items-center justify-between mb-2">
                <span className="font-semibold text-slate-800">{c.user?.name ?? 'Анонимен'}</span>
                <span className="text-sm text-slate-500">{formatDate(c.created_at)}</span>
              </div>
              <StarRating value={c.rating} readonly size="sm" />
              {c.body && <p className="mt-2 text-slate-600 whitespace-pre-wrap">{c.body}</p>}
            </li>
          ))}
        </ul>
      )}

      <div className="border-t border-slate-200 pt-6">
        {token ? (
          <form onSubmit={handleSubmit} className="space-y-4">
            <div>
              <label className="block text-sm font-semibold text-slate-700 mb-2">
                Вашият рейтинг – кликнете върху звездите (1–5)
              </label>
              <StarRating value={rating} onChange={setRating} readonly={false} size="md" />
            </div>
            <div>
              <label className="block text-sm font-semibold text-slate-700 mb-2">Коментар (по избор)</label>
              <textarea
                value={body}
                onChange={(e) => setBody(e.target.value)}
                rows={3}
                className="w-full px-4 py-3 rounded-xl border border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Споделете впечатленията си за този инструмент..."
                maxLength={2000}
              />
            </div>
            {msg && (
              <p className={msg.type === 'ok' ? 'text-green-600' : 'text-red-600'}>{msg.text}</p>
            )}
            <button
              type="submit"
              disabled={submitting || rating < 1}
              className="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold rounded-xl transition-colors"
            >
              {submitting ? 'Изпращане...' : 'Публикувай коментар'}
            </button>
          </form>
        ) : (
          <LoginForm onSuccess={refreshToken} />
        )}
      </div>
    </div>
  );
}
