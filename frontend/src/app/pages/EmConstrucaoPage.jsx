import { Construction } from 'lucide-react'

export default function EmConstrucaoPage({ title }) {
  return (
    <div>
      <h1 className="text-2xl font-bold text-slate-800">{title}</h1>
      <div className="mt-6 flex items-center gap-3 rounded-lg border border-dashed border-slate-300 bg-white p-6 text-slate-500">
        <Construction className="size-6 shrink-0" aria-hidden="true" />
        <p>Este módulo ainda está em construção.</p>
      </div>
    </div>
  )
}