import { Menu } from 'lucide-react'

export default function Topbar({ onOpenMenu }) {
  return (
    <header className="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-slate-200 bg-white px-4">
      <button
        type="button"
        onClick={onOpenMenu}
        aria-label="Abrir menu"
        className="rounded-md p-2 text-slate-600 hover:bg-slate-100 md:hidden"
      >
        <Menu className="size-5" />
      </button>

      <span className="font-semibold text-slate-800 md:hidden">Mini ERP</span>

      <div className="ml-auto text-sm text-slate-500">Usuário</div>
    </header>
  )
}