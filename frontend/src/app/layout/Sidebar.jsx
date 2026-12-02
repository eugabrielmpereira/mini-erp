import { ChevronsLeft, ChevronsRight } from 'lucide-react'
import { NavLink } from 'react-router'
import { navItems } from './navItems'

export default function Sidebar({ collapsed = false, onToggleCollapse, onNavigate }) {
  return (
    <div className="flex h-full flex-col bg-slate-800 text-white">
      <div className="flex h-14 items-center justify-center px-4">
        <span className="text-lg font-bold">{collapsed ? 'ME' : 'Mini ERP'}</span>
      </div>

      <nav className="flex flex-1 flex-col gap-1 px-2">
        {navItems.map(({ label, to, icon: Icon }) => (
          <NavLink
            key={to}
            to={to}
            end={to === '/'}
            onClick={onNavigate}
            aria-label={collapsed ? label : undefined}
            className={({ isActive }) =>
              [
                'group relative flex items-center gap-3 rounded-md px-3 py-2 text-sm transition-colors',
                isActive ? 'bg-slate-700 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white',
                collapsed ? 'justify-center' : '',
              ].join(' ')
            }
          >
            <Icon className="size-5 shrink-0" aria-hidden="true" />
            {collapsed ? (
              <span className="pointer-events-none absolute left-full z-50 ml-2 hidden whitespace-nowrap rounded bg-slate-900 px-2 py-1 text-xs text-white shadow group-hover:block group-focus-visible:block">
                {label}
              </span>
            ) : (
              <span>{label}</span>
            )}
          </NavLink>
        ))}
      </nav>

      {onToggleCollapse && (
        <button
          type="button"
          onClick={onToggleCollapse}
          aria-label={collapsed ? 'Expandir menu' : 'Recolher menu'}
          className="m-2 flex items-center justify-center rounded-md p-2 text-slate-300 hover:bg-slate-700 hover:text-white"
        >
          {collapsed ? <ChevronsRight className="size-5" /> : <ChevronsLeft className="size-5" />}
        </button>
      )}
    </div>
  )
}