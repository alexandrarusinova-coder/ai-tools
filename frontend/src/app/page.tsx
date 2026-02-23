'use client';

import { useEffect, useState, useCallback } from 'react';
import Link from 'next/link';

import { ToolImage } from '@/components/ToolImage';

type Category = { id: number; name: string };
type Role = { id: number; name: string };
type Tag = { id: number; name: string };
type Tool = {
  id: number;
  name: string;
  link: string;
  image?: string | null;
  image_url?: string | null;
  documentation_link?: string | null;
  description: string;
  how_to_use: string;
  real_examples?: string | null;
  categories: Category[];
  roles: Role[];
  tags?: Tag[];
  average_rating?: number;
  is_top_rated?: boolean;
};

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8201/api';
const BACKEND_URL = process.env.NEXT_PUBLIC_BACKEND_URL || 'http://localhost:8201';

export default function Home() {
  const [tools, setTools] = useState<Tool[]>([]);
  const [categories, setCategories] = useState<Category[]>([]);
  const [roles, setRoles] = useState<Role[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [search, setSearch] = useState('');
  const [searchDebounced, setSearchDebounced] = useState('');
  const [categoryId, setCategoryId] = useState<string>('');
  const [roleId, setRoleId] = useState<string>('');

  useEffect(() => {
    const t = setTimeout(() => setSearchDebounced(search), 300);
    return () => clearTimeout(t);
  }, [search]);

  const fetchTools = useCallback(() => {
    setLoading(true);
    const params = new URLSearchParams();
    if (searchDebounced.trim()) params.set('search', searchDebounced.trim());
    if (categoryId) params.set('category', categoryId);
    if (roleId) params.set('role', roleId);
    fetch(`${API_URL}/tools?${params}`)
      .then((res) => {
        if (!res.ok) throw new Error('Неуспешно зареждане на инструменти');
        return res.json();
      })
      .then((data) => {
        setTools(data);
        setError(null);
      })
      .catch((err) => setError(err.message))
      .finally(() => setLoading(false));
  }, [searchDebounced, categoryId, roleId]);

  useEffect(() => {
    fetch(`${API_URL}/categories`).then((r) => r.json()).then(setCategories).catch(() => {});
    fetch(`${API_URL}/roles`).then((r) => r.json()).then(setRoles).catch(() => {});
  }, []);

  useEffect(() => {
    fetchTools();
  }, [fetchTools]);

  return (
    <main className="min-h-screen bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 text-white">
      <div className="max-w-6xl mx-auto px-4 py-12">
        <header className="text-center mb-12">
          <h1 className="text-5xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">
            AI Tool Share
          </h1>
          <p className="text-xl text-slate-400 mt-3 max-w-xl mx-auto">
            Платформа за споделяне на AI инструменти в екипа.
          </p>
          <div className="flex gap-3 justify-center mt-6">
            <a
              href={`${BACKEND_URL}/login`}
              className="inline-block px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-lg transition-colors shadow-lg shadow-blue-500/25"
            >
              Влизане
            </a>
            <a
              href={`${BACKEND_URL}/register`}
              className="inline-block px-8 py-3 bg-slate-600 hover:bg-slate-500 text-white font-semibold rounded-lg transition-colors border border-slate-500"
            >
              Регистрация
            </a>
          </div>
        </header>

        <div className="mb-8 flex flex-col sm:flex-row gap-4">
          <input
            type="text"
            placeholder="Търси по име, описание или таг (напр. ChatGPT)..."
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            className="flex-1 px-4 py-2.5 rounded-lg bg-slate-800 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <select
            value={categoryId}
            onChange={(e) => setCategoryId(e.target.value)}
            className="px-4 py-2.5 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Всички категории</option>
            {categories.map((c) => (
              <option key={c.id} value={c.id}>{c.name}</option>
            ))}
          </select>
          <select
            value={roleId}
            onChange={(e) => setRoleId(e.target.value)}
            className="px-4 py-2.5 rounded-lg bg-slate-800 border border-slate-600 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Всички роли</option>
            {roles.map((r) => (
              <option key={r.id} value={r.id}>{r.name}</option>
            ))}
          </select>
        </div>

        {loading && (
          <div className="text-center py-16">
            <div className="inline-block w-10 h-10 border-2 border-blue-500 border-t-transparent rounded-full animate-spin" />
            <p className="text-slate-400 mt-4">Зареждане на инструменти...</p>
          </div>
        )}

        {error && (
          <div className="text-center py-8 px-4 bg-red-500/20 border border-red-500/50 rounded-xl text-red-300">
            {error}
          </div>
        )}

        {!loading && !error && tools.length === 0 && (
          <div className="text-center py-16 text-slate-400">
            Все още няма добавени AI инструменти.
          </div>
        )}

        {!loading && !error && tools.length > 0 && (
          <section className="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {tools.map((tool) => (
              <article
                key={tool.id}
                className="group relative bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col"
              >
                <Link href={`/tools/${tool.id}`} className="block flex-grow relative">
                <div className="relative">
                  <ToolImage src={tool.image_url} alt={tool.name} size="card" className="rounded-t-2xl" />
                  {tool.is_top_rated && (
                    <span className="absolute top-2 right-2 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-gradient-to-r from-amber-400 via-yellow-400 to-amber-500 text-amber-900 rounded-lg shadow-[0_0_12px_rgba(251,191,36,0.5)] ring-1 ring-amber-500/30">
                      Top Rated
                    </span>
                  )}
                </div>
                <div className="p-5 flex flex-col flex-grow">
                  <h2 className="text-lg font-bold text-slate-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition-colors">
                    {tool.name}
                  </h2>
                  <p className="text-slate-600 text-sm line-clamp-2 flex-grow mb-3 pointer-events-none">
                    {tool.description}
                  </p>
                  {(tool.categories?.length > 0 || tool.roles?.length > 0 || tool.tags?.length) ? (
                    <div className="flex flex-wrap gap-2 mb-4">
                      {tool.categories?.map((c) => (
                        <span
                          key={c.id}
                          className="px-2.5 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700"
                        >
                          {c.name}
                        </span>
                      ))}
                      {tool.roles?.map((r) => (
                        <span
                          key={r.id}
                          className="px-2.5 py-1 text-xs font-semibold rounded-full bg-cyan-100 text-cyan-700"
                        >
                          {r.name}
                        </span>
                      ))}
                      {tool.tags?.slice(0, 3).map((t) => (
                        <span
                          key={t.id}
                          className="px-2 py-0.5 text-xs font-medium rounded-full bg-slate-100 text-slate-600"
                        >
                          {t.name}
                        </span>
                      ))}
                    </div>
                  ) : null}
                  </div>
                </Link>
                <div className="p-5 pt-0 mt-[-1rem] flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                  <a
                    href={tool.link}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-colors shadow-sm"
                  >
                    Отвори сайта ↗
                  </a>
                  <Link href={`/tools/${tool.id}`} className="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-600 hover:bg-slate-500 text-white font-semibold rounded-xl transition-colors">
                    Коментари →
                  </Link>
                  {tool.documentation_link && (
                    <a
                      href={tool.documentation_link}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="text-sm text-slate-500 hover:text-slate-700 font-medium self-center"
                    >
                      Документация
                    </a>
                  )}
                </div>
              </article>
            ))}
          </section>
        )}
      </div>
    </main>
  );
}
