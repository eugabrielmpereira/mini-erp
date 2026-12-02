import { createBrowserRouter } from 'react-router'
import AppLayout from './layout/AppLayout'
import HomePage from './pages/HomePage'
import LoginPage from './pages/LoginPage'
import NotFoundPage from './pages/NotFoundPage'
import EmConstrucaoPage from './pages/EmConstrucaoPage'

export const router = createBrowserRouter([
  { path: '/login', element: <LoginPage /> },
  {
    path: '/',
    element: <AppLayout />,
    children: [
      { index: true, element: <HomePage /> },
      { path: 'cadastros', element: <EmConstrucaoPage title="Cadastros" /> },
      { path: 'financeiro', element: <EmConstrucaoPage title="Financeiro" /> },
      { path: 'administracao', element: <EmConstrucaoPage title="Administração" /> },
    ],
  },
  
  { path: '*', element: <NotFoundPage /> },
])