import { Outlet } from 'react-router'
import Sidebar from './Sidebar'
import Topbar from './Topbar'
import { useSidebar } from './useSidebar'

export default function AppLayout() {
  const { collapsed, toggleCollapsed, mobileOpen, openMobile, closeMobile } = useSidebar()

  return (
    <div className="flex min-h-screen bg-slate-50">
      <aside
        className={`sticky top-0 hidden h-screen shrink-0 transition-[width] duration-200 md:block ${collapsed ? 'w-16' : 'w-60'}`}
      >
        <Sidebar collapsed={collapsed} onToggleCollapse={toggleCollapsed} />
      </aside>

      {mobileOpen && (
        <div className="fixed inset-0 z-40 md:hidden">
          <div className="absolute inset-0 bg-black/50" onClick={closeMobile} aria-hidden="true" />
          <aside className="absolute inset-y-0 left-0 w-64 shadow-xl">
            <Sidebar onNavigate={closeMobile} />
          </aside>
        </div>
      )}

      <div className="flex min-w-0 flex-1 flex-col">
        <Topbar onOpenMenu={openMobile} />
        <main className="flex-1 p-6">
          <Outlet />
        </main>
      </div>
    </div>
  )
}