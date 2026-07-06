# Proyecto: Sanchez Pharma - Planificación Integral (Sesión 02 y 03)

## 1. Identidad Organizacional
Basado en los lineamientos de gestión institucional y los marcos de calidad extraídos de los documentos académicos, se define la identidad de **Sanchez Pharma**:

### 1.1 Misión
"Brindar soluciones farmacéuticas integrales y servicios de salud de alta calidad, empleando tecnología de vanguardia y un equipo humano con sólidos valores éticos y científicos, orientados a mejorar la calidad de vida y el bienestar sostenible de nuestra comunidad."

### 1.2 Visión
"Ser la red farmacéutica líder y referente en innovación digital y responsabilidad social en la región para el año 2026, reconocida por nuestra excelencia en el servicio al cliente y la mejora continua bajo estándares internacionales de calidad."

### 1.3 Valores Organizacionales
*   **Integridad:** Actuar con transparencia y ética en la dispensación de salud.
*   **Innovación:** Adoptar tecnologías IT para optimizar la experiencia del paciente.
*   **Compromiso:** Responsabilidad con el desarrollo sostenible y el acceso a la salud.

### 1.4 Valores Scrum (Pilares de Comportamiento)
Siguiendo la Sesión 05, el equipo adopta:
*   **Coraje:** Para enfrentar problemas complejos y decir la verdad sobre el progreso.
*   **Foco:** Concentración total en el trabajo del Sprint y los objetivos del equipo.
*   **Compromiso:** Con las metas del equipo y la calidad del producto.
*   **Respeto:** Valorar la autonomía y competencia de cada miembro del equipo.
*   **Apertura:** Transparencia total sobre el trabajo, los desafíos y los aprendizajes.

---

## 2. Filosofía Ágil (Sesión 04)
El proyecto Sanchez Pharma se rige por los valores y principios del **Manifiesto Ágil** para maximizar la entrega de valor al cliente:

### 2.1 Valores Ágiles
1.  **Individuos e interacciones** sobre procesos y herramientas.
2.  **Software funcionando** sobre documentación extensiva.
3.  **Colaboración con el cliente** sobre negociación contractual.
4.  **Respuesta ante el cambio** sobre seguir un plan rígido.

### 2.2 Pilares del Empirismo
El control de procesos empírico se basa en:
1.  **Transparencia:** Artefactos y procesos visibles para todos los interesados.
2.  **Inspección:** Revisión frecuente del progreso y el incremento para detectar desviaciones.
3.  **Adaptación:** Ajuste rápido de planes y procesos ante nuevos aprendizajes o cambios.

### 2.3 Principios Clave Aplicados
*   **Entrega continua:** Liberar incrementos funcionales cada 2 semanas (iterativo e incremental).
*   **Excelencia técnica:** Atención continua al diseño y la calidad (Refactorización y TDD).
*   **Simplicidad:** El arte de maximizar la cantidad de trabajo NO realizado (foco en valor).
*   **Mejora continua:** Ajustar procesos en cada Retrospectiva basándose en evidencia.

---

## 3. Público Objetivo (Target Audience)
El proyecto se dirige a un ecosistema de usuarios diversificado:

*   **Pacientes Crónicos:** Personas que requieren medicación regular y seguimiento de stock.
*   **Familias Locales:** Usuarios que buscan rapidez y confianza en productos de primera necesidad y cuidado personal.
*   **Usuarios Digitales:** Personas entre 18 y 55 años que prefieren la gestión de pedidos, consultas de precios y delivery a través de plataformas web/móviles.
*   **Adultos Mayores:** Segmento que requiere interfaces accesibles y recordatorios de medicación.

---

## 4. Análisis de Interesados (Stakeholders)
Aplicando la definición de Freeman (1984) y los lineamientos de la Sesión 02 y 03, se clasifican los interesados según su impacto y relación con el proyecto:

### 3.1 Clasificación de Stakeholders

| Interesado | Tipo | Rol / Interés | Influencia / Poder |
| :--- | :--- | :--- | :--- |
| **Sponsors (Dueños)** | Interno | Rentabilidad, cumplimiento de visión y provisión de recursos. | Muy Alto |
| **Project Manager (PM)** | Interno | Gestión del alcance, tiempo, costo y calidad del proyecto. | Alto |
| **Equipo de Desarrollo** | Interno | Implementación técnica, arquitectura y cumplimiento de Sprints. | Alto |
| **Personal Farmacéutico** | Interno | Usuarios clave del sistema, validación de procesos de ventas. | Medio |
| **Clientes / Pacientes** | Externo | Acceso a medicamentos, seguridad de datos y experiencia de uso. | Alto |
| **Proveedores (Droguerías)** | Externo | Integración de stock, tiempos de respuesta y logística. | Medio |
| **Entes Reguladores (DIGEMID)** | Externo | Cumplimiento legal y normativo del sector salud. | Muy Alto |
| **Competencia** | Externo | Análisis de mercado y diferenciación del servicio. | Bajo |
| **Comunidad / Sociedad** | Externo | Acceso democrático a la salud y responsabilidad social. | Medio |
| **Universidad / Mentores** | Externo | Validación académica y técnica de los estándares aplicados. | Alto |

### 3.2 Matriz de Comunicación y Gestión
*   **Gestionar de cerca (Sponsors/PM/IT):** Reuniones diarias y reportes detallados.
*   **Mantener Satisfechos (Clientes/Reguladores):** Asegurar calidad y cumplimiento normativo.
*   **Mantener Informados (Farmacéuticos/Proveedores):** Boletines de cambios y actualizaciones de stock.
*   **Monitorear (Competencia):** Vigilancia tecnológica y de mercado.

---

## 5. Análisis del Entorno (Cynefin, VUCA y BANI)
Para garantizar la resiliencia de Sanchez Pharma, clasificamos el dominio del proyecto:

### 5.1 Marco Cynefin (Toma de Decisiones)
Basado en la Sesión 04, el desarrollo de Sanchez Pharma se ubica en el **Dominio Complejo**:
*   **Causa y Efecto:** Solo se entienden en retrospectiva.
*   **Estrategia:** *Probar → Sentir → Responder*.
*   **Justificación:** Los requisitos de salud y la tecnología digital cambian constantemente; no hay una "receta única" y se requiere experimentación constante para innovar en el servicio farmacéutico.

### 5.2 Entorno VUCA (Volatilidad, Incertidumbre, Complejidad, Ambigüedad)
*   **Volatilidad:** Cambios rápidos en los precios de medicamentos y demanda del mercado. *Respuesta: Agilidad en el ajuste de catálogos.*
*   **Incertidumbre (Uncertainty):** Nuevas normativas de salud post-pandemia. *Respuesta: Monitoreo regulatorio constante.*
*   **Complejidad:** Interdependencia entre stock global, logística local y normativas de seguridad digital. *Respuesta: Arquitectura de software modular.*
*   **Ambigüedad:** Falta de claridad en la adopción de nuevas tecnologías por pacientes adultos mayores. *Respuesta: Pruebas de usabilidad continuas.*

### 5.3 Entorno BANI (Frágil, Ansioso, No lineal, Incomprensible)
*   **Frágil (Brittle):** La infraestructura IT puede fallar ante ciberataques. *Respuesta: Implementación de 2FA y copias de seguridad redundantes.*
*   **Ansioso (Anxious):** Presión por la inmediatez de los pedidos y la salud del paciente. *Respuesta: Transparencia en el tracking de pedidos.*
*   **No Lineal (Non-linear):** Un pequeño error en el stock puede causar grandes problemas en la cadena de salud. *Respuesta: Automatización de alertas de inventario.*
*   **Incomprensible (Incomprehensible):** El volumen masivo de datos de salud puede ser difícil de procesar. *Respuesta: Dashboard con analítica clara y visual.*

---

## 6. Artefactos de Gestión de Proyectos (Sesión 05)
Siguiendo los estándares de gestión IT, se definen los siguientes componentes estructurales:

### 6.1 Estructura de Desglose de Trabajo (WBS / EDT)
1.  **Gestión del Proyecto:** Planificación, Sprints, Cierre.
2.  **Infraestructura:** Servidor (XAMPP), Base de Datos (MySQL), Laravel setup.
3.  **Desarrollo Backend:** Auth (2FA), CRUDs, Lógica de pedidos.
4.  **Desarrollo Frontend:** UI/UX Premium, Diseño responsivo.
5.  **Aseguramiento de Calidad (QA):** Testing unitario e integración.
6.  **Despliegue:** Manuales, documentación técnica y puesta en producción.

### 6.2 Matriz de Riesgos
| Riesgo | Probabilidad | Impacto | Estrategia de Respuesta |
| :--- | :--- | :--- | :--- |
| **Ataque SQL Injection/XSS** | Baja | Muy Alto | Uso de Eloquent y validación de Laravel. |
| **Inconsistencia de Stock** | Media | Alto | Implementación de Transacciones de Base de Datos. |
| **Baja adopción de usuarios** | Media | Medio | Prototipado rápido y feedback temprano (Agile). |
| **Pérdida de datos** | Baja | Muy Alto | Backups diarios automatizados. |

### 6.3 Cronograma (Milestones)
*   **Hito 1 (Semana 2):** Entorno de desarrollo y Auth (2FA) completado.
*   **Hito 2 (Semana 6):** MVP de Catálogo y Carrito funcional.
*   **Hito 3 (Semana 10):** Dashboard administrativo y reportes listos.
*   **Hito 4 (Semana 12):** Pruebas finales, documentación y entrega.

---

## 7. Enfoques de Gestión (Approaches)
El proyecto Sanchez Pharma adoptará un modelo flexible basado en los enfoques de la Sesión 02:

*   **Enfoque Predictivo (Waterfall):** Se aplicará exclusivamente para la definición de hitos legales y regulatorios iniciales, donde el alcance es fijo.
*   **Enfoque Adaptativo (Ágil - Scrum):** Es el enfoque principal para el desarrollo de software. Permite entregas incrementales y respuestas rápidas a cambios en el feedback del cliente.
*   **Enfoque Híbrido:** Combinación estratégica que utiliza una estructura de hitos predictivos para la gestión de presupuesto y plazos, pero una ejecución ágil para el desarrollo del producto final.

---

## 8. Objetivos a Alcanzar

### 8.1 Objetivos Estratégicos
*   **Transformación Digital:** Migrar el 100% de la gestión manual a una plataforma Laravel automatizada.
*   **Excelencia en el Servicio:** Reducir los tiempos de espera en pedidos en un 40% durante el primer año.

### 8.2 Objetivos del Proyecto (SMART)
*   **Desarrollo:** Entregar un Producto Mínimo Viable (MVP) funcional en 12 semanas utilizando el framework Scrum.
*   **Seguridad:** Implementar protocolos de autenticación 2FA y roles granulares (incluyendo el rol "Ingeniero de Sistemas").
*   **Calidad:** Alcanzar una cobertura de pruebas unitarias superior al 80% antes del lanzamiento final.

---

## 9. Requerimientos del Sistema

### 7.1 Requerimientos Funcionales (RF)
1.  **RF01 - Gestión de Catálogo:** El sistema debe permitir el CRUD de productos, categorías y marcas con imágenes.
2.  **RF02 - Sistema de Ventas:** Implementación de carrito de compras, gestión de pedidos y generación de comprobantes.
3.  **RF03 - Control de Usuarios:** Registro con validación de correo, roles (*Admin, Vendedor, Cliente, Ingeniero*) y 2FA.
4.  **RF04 - Reportes y Dashboard:** Visualización de métricas de ventas y stock en tiempo real.

### 7.2 Requerimientos No Funcionales (RNF)
1.  **RNF01 - Seguridad:** Cifrado de datos sensibles y protección contra ataques OWASP Top 10.
2.  **RNF02 - Usabilidad:** Diseño responsivo y amigable (UX/UI Premium) basado en estándares modernos.
3.  **RNF03 - Disponibilidad:** El sistema debe garantizar un uptime del 99.9% en entorno de producción.

### 7.3 Historias de Usuario (Ejemplo)
*   **Como** Cliente, **quiero** buscar medicamentos por nombre o categoría **para** encontrarlos rápidamente y realizar mi compra.
*   **Como** Administrador, **quiero** recibir alertas de bajo stock **para** realizar pedidos a proveedores a tiempo.

---

## 10. Marco de Gestión Ágil (Scrum Avanzado)
Integrando la información de la Sesión 04 y 05, se definen los estándares operativos:

### 10.1 Roles Scrum (Responsabilidades)
*   **Product Owner (PO):** Único responsable de gestionar el **Product Backlog** y maximizar el valor del producto. Decide el *Por qué* y el *Qué*.
*   **Scrum Master (SM):** Facilitador y líder servicial. Responsable de la efectividad del equipo, elimina impedimentos y asegura la adopción de la teoría Scrum.
*   **Developers:** Equipo multifuncional encargado de crear el incremento utilizable. Responsables del *Cómo* y de instilar calidad según el DoD.

### 10.2 Eventos (Ceremonias Timeboxed)
*   **The Sprint:** Ciclo de 2 semanas. Contenedor de todos los eventos. No se hacen cambios que pongan en riesgo el Sprint Goal.
*   **Sprint Planning (Máx 4h para 2 semanas):** Se define el *Sprint Goal*, se seleccionan PBIs y se crea el plan de acción (Sprint Backlog).
*   **Daily Scrum (15 min):** Sincronización para inspeccionar el progreso hacia el Sprint Goal y adaptar el Sprint Backlog si es necesario.
*   **Sprint Review (Máx 2h):** Inspección del incremento funcional con stakeholders para obtener feedback y adaptar el Product Backlog.
*   **Sprint Retrospective (Máx 1.5h):** El equipo inspecciona sus personas, relaciones, procesos y herramientas para planificar mejoras de calidad.

### 10.3 Artefactos y Gestión de Calidad
*   **Product Backlog:** Lista viva y ordenada (bajo criterios **DEEP**: Detallado, Estimado, Emergente, Priorizado).
*   **Sprint Backlog:** Pronóstico (forecast) de trabajo para el Sprint. Incluye el Sprint Goal y el plan para el incremento.
*   **Incremento:** Valor tangible y usable generado. Debe cumplir estrictamente con el **DoD**.
*   **Definition of Ready (DoR):** Filtro previo para PBIs (Historia clara, criterios de aceptación definidos, dependencias resueltas, estimación técnica).
*   **Definition of Done (DoD):** Lista de control de calidad final (Código revisado, tests unitarios pasados, documentación actualizada, sin errores críticos).
*   **Gestión Técnica:** Uso de **Spikes** para investigación técnica y reducción de incertidumbre, y monitoreo de la **Deuda Técnica** para asegurar sostenibilidad.

---
*Documento elaborado para el inicio oficial del proyecto Sanchez Pharma - 2026.*

---
*Documento elaborado para el inicio oficial del proyecto Sanchez Pharma - 2026.*
