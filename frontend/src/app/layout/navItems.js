import { House, Settings, Users, Wallet } from 'lucide-react'

export const navItems = [
  { label: 'Início', to: '/', icon: House },
  { label: 'Cadastros', to: '/cadastros', icon: Users },
  { label: 'Financeiro', to: '/financeiro', icon: Wallet },
  { label: 'Administração', to: '/administracao', icon: Settings },
]