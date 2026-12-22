import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { createBrowserRouter, createHashRouter, RouterProvider } from 'react-router';
import { Layout } from './Layout';
import { Home } from './pages/Home';
import { Diensten } from './pages/Diensten';
import { Activiteiten } from './pages/Activiteiten';
import { Vrijwilligers } from './pages/Vrijwilligers';
import { Verhalen } from './pages/Verhalen';
import { Doneren } from './pages/Doneren';
import { Contact } from './pages/Contact';
import { NotFound } from './pages/NotFound';
import './keeting.css';

const routes = [
  {
    element: <Layout />,
    errorElement: <p className="wrap block">Er ging iets mis. <a href="./">Laad de site opnieuw</a>.</p>,
    children: [
      { path: '/', element: <Home /> },
      { path: '/hulp-diensten', element: <Diensten /> },
      { path: '/activiteiten', element: <Activiteiten /> },
      { path: '/vrijwilligers', element: <Vrijwilligers /> },
      { path: '/verhalen', element: <Verhalen /> },
      { path: '/doneren', element: <Doneren /> },
      { path: '/contact', element: <Contact /> },
      { path: '*', element: <NotFound /> },
    ],
  },
];

// Het losse HTML-bestand opent zonder server en gebruikt daarom adressen met een #.
const router = import.meta.env.MODE === 'single'
  ? createHashRouter(routes)
  : createBrowserRouter(routes, { basename: import.meta.env.BASE_URL.replace(/\/$/, '') });

createRoot(document.getElementById('root')!).render(<StrictMode><RouterProvider router={router} /></StrictMode>);
