import { useEffect, useState } from 'react'

const STORAGE_KEY = 'mini-erp:sidebar-collapsed'

function readCollapsed() {
  try {
    return localStorage.getItem(STORAGE_KEY) === 'true'
  } catch {
    return false
  }
}

export function useSidebar() {
  const [collapsed, setCollapsed] = useState(readCollapsed)
  const [mobileOpen, setMobileOpen] = useState(false)

  useEffect(() => {
    try {
      localStorage.setItem(STORAGE_KEY, String(collapsed))
    } catch {
      // Navegador sem armazenamento disponível: segue sem salvar.
    }
  }, [collapsed])

    useEffect(() => {
    if (!mobileOpen) return

    function handleKeyDown(event) {
      if (event.key === 'Escape') setMobileOpen(false)
    }

    window.addEventListener('keydown', handleKeyDown)
    return () => window.removeEventListener('keydown', handleKeyDown)
  }, [mobileOpen])

  return {
    collapsed,
    toggleCollapsed: () => setCollapsed((value) => !value),
    mobileOpen,
    openMobile: () => setMobileOpen(true),
    closeMobile: () => setMobileOpen(false),
  }
}