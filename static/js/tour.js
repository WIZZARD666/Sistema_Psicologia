/**
 * Sistema de Psicología - Tours Interactivos con Driver.js
 * Recorridos guiados para los 9 módulos del sistema.
 */
(function () {
  const TOUR_AUTO_KEY = 'sp_tour_auto';

  const MODULE_TOURS = {
    main: [
      {
        element: '#sidebar',
        popover: {
          title: 'Menú de Navegación',
          description: 'Desde aquí puede acceder rápidamente a todos los módulos clínicos y administrativos según su rol.',
          side: 'right',
        },
      },
      {
        element: '#dashboard-kpis',
        popover: {
          title: 'Indicadores Clave (KPI)',
          description: 'Visualice el total de pacientes/atletas, historias clínicas activas, tests aplicados y citas programadas.',
          side: 'bottom',
        },
      },
      {
        element: '#dashboard-charts',
        popover: {
          title: 'Estadísticas Visuales',
          description: 'Gráficas interactivas adaptadas al modo claro y oscuro para monitorear el rendimiento mensual.',
          side: 'top',
        },
      },
      {
        element: '#dashboard-widgets',
        popover: {
          title: 'Agenda y Bienestar Psico',
          description: 'Consulte las próximas citas, mensajes motivacionales y el mini juego interactivo de relajación.',
          side: 'top',
        },
      },
    ],
    pacientes: [
      {
        element: '#page-header-actions',
        popover: {
          title: 'Acciones del Módulo Pacientes',
          description: 'Use "+ Incluir Paciente" para registrar un nuevo atleta/paciente o "Reporte PDF" para exportar el listado.',
          side: 'bottom',
        },
      },
      {
        element: '#tabla-pacientes-wrapper',
        popover: {
          title: 'Listado de Pacientes',
          description: 'Busque, ordene y gestione registros con los botones uniformes de Modificar y Eliminar.',
          side: 'top',
        },
      },
    ],
    personal: [
      {
        element: '#page-header-actions',
        popover: {
          title: 'Gestión de Personal',
          description: 'Registre psicólogos, doctores y personal administrativo o genere el reporte PDF del equipo.',
          side: 'bottom',
        },
      },
      {
        element: '#tabla-personal-wrapper',
        popover: {
          title: 'Directorio del Personal',
          description: 'Visualice cédula, especialidad/rol y administre permisos de acceso.',
          side: 'top',
        },
      },
    ],
    cita: [
      {
        element: '#page-header-actions',
        popover: {
          title: 'Agenda de Citas',
          description: 'Programe nuevas sesiones psicológicas o exporte la agenda en PDF.',
          side: 'bottom',
        },
      },
      {
        element: '#calendar-container',
        popover: {
          title: 'Calendario Interactivo',
          description: 'Haga clic en una fecha para agendar o seleccione un evento existente para editarlo o eliminarlo.',
          side: 'top',
        },
      },
    ],
    test: [
      {
        element: '#page-header-actions',
        popover: {
          title: 'Tests Psicológicos Deportivos',
          description: 'Aplique instrumentos de Confianza, Importancia o POMS y genere reportes PDF individuales.',
          side: 'bottom',
        },
      },
      {
        element: '#tabla-tests-wrapper',
        popover: {
          title: 'Evaluaciones Registradas',
          description: 'Filtre por paciente y consulte los resultados detallados de cada evaluación.',
          side: 'top',
        },
      },
    ],
    historial: [
      {
        element: '#page-header-actions',
        popover: {
          title: 'Historias Clínicas',
          description: 'Registre la anamnesis completa del atleta/paciente y exporte el expediente en PDF.',
          side: 'bottom',
        },
      },
      {
        element: '#tabla-historia-wrapper',
        popover: {
          title: 'Expedientes Clínicos',
          description: 'Acceda rápidamente a modificar o consultar antecedentes, hábitos y compromiso terapéutico.',
          side: 'top',
        },
      },
    ],
    tratamiento: [
      {
        element: '#page-header-actions',
        popover: {
          title: 'Planes de Tratamiento',
          description: 'Registre diagnósticos, tipos de intervención y seguimiento clínico.',
          side: 'bottom',
        },
      },
      {
        element: '#tabla-tratamiento-wrapper',
        popover: {
          title: 'Seguimiento Terapéutico',
          description: 'Supervise el estado actual de cada tratamiento y actualice las observaciones.',
          side: 'top',
        },
      },
    ],
    reportes: [
      {
        element: '#reportes-filtros',
        popover: {
          title: 'Filtros Paramétricos',
          description: 'Combine módulo, rango de fechas, género, edad, estado o especialista para generar análisis precisos.',
          side: 'bottom',
        },
      },
      {
        element: '#reportes-resultados',
        popover: {
          title: 'Resultados y Exportación PDF',
          description: 'Visualice KPIs dinámicos, gráficas y tabla resumen antes de exportar a PDF.',
          side: 'top',
        },
      },
    ],
    profile: [
      {
        element: '#perfil-datos-card',
        popover: {
          title: 'Información Personal',
          description: 'Actualice su nombre, teléfono y dirección o especialidad profesional.',
          side: 'bottom',
        },
      },
      {
        element: '#perfil-preferencias-card',
        popover: {
          title: 'Preferencias del Sistema',
          description: 'Active el Modo Oscuro, el Tour Guiado automático y la cantidad de filas por tabla.',
          side: 'top',
        },
      },
    ],
  };

  function startTour(moduleName) {
    const mod = moduleName || document.body.dataset.module || 'main';
    const steps = (MODULE_TOURS[mod] || MODULE_TOURS.main).filter((s) =>
      document.querySelector(s.element)
    );

    if (!window.driver || !window.driver.js || !window.driver.js.driver) {
      if (window.SystemAlerts) {
        window.SystemAlerts.warning('Tour no disponible', 'La librería Driver.js no pudo inicializarse.');
      }
      return;
    }

    if (steps.length === 0) {
      if (window.SystemAlerts) {
        window.SystemAlerts.toast('No hay pasos de recorrido visibles en esta pantalla.', 'info');
      }
      return;
    }

    const driverObj = window.driver.js.driver({
      showProgress: true,
      animate: true,
      allowClose: true,
      popoverClass: 'sistema-tour-popover',
      nextBtnText: 'Siguiente →',
      prevBtnText: '← Anterior',
      doneBtnText: 'Finalizar',
      progressText: '{{current}} de {{total}}',
      steps,
    });

    driverObj.drive();
  }

  document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const currentMod = document.body.dataset.module || 'main';

    if (params.get('tour') === '1') {
      setTimeout(() => startTour(currentMod), 450);
    } else if (localStorage.getItem(TOUR_AUTO_KEY) === 'true') {
      const seenKey = `sp_tour_seen_${currentMod}`;
      if (!sessionStorage.getItem(seenKey)) {
        sessionStorage.setItem(seenKey, '1');
        setTimeout(() => startTour(currentMod), 550);
      }
    }
  });

  window.SystemTour = {
    start: startTour,
    goAndTour(modulePagina) {
      const currentMod = document.body.dataset.module || 'main';
      if (currentMod === modulePagina) {
        if (window.SystemUI) window.SystemUI.closeModal('helpCenterModal');
        startTour(modulePagina);
      } else {
        window.location.href = `?pagina=${encodeURIComponent(modulePagina)}&tour=1`;
      }
    },
  };
})();
