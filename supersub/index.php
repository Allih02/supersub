<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';
requireLogin();
?>

<?php include 'includes/header.php'; ?>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/date-fns@1.29.0/index.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns@1.1.0/dist/chartjs-adapter-date-fns.bundle.min.js"></script>

<style>
/* Modern Dashboard Styles */
.modern-dashboard {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: var(--space-3xl);
}

.dashboard-wrapper {
    max-width: 1400px;
    margin: 0 auto;
}

.welcome-hero {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: var(--radius-xl);
    padding: var(--space-4xl);
    margin-bottom: var(--space-3xl);
    box-shadow: var(--shadow-2xl);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.welcome-hero::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    opacity: 0.1;
    border-radius: 50%;
    transform: translate(100px, -100px);
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.hero-title {
    font-size: var(--text-4xl);
    font-weight: var(--font-bold);
    color: var(--text-color);
    margin-bottom: var(--space-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-lg);
}

.hero-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: var(--text-2xl);
    box-shadow: var(--shadow-lg);
}

.hero-subtitle {
    font-size: var(--text-lg);
    color: var(--text-muted);
    font-weight: var(--font-medium);
    line-height: var(--leading-relaxed);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: var(--space-lg);
    margin-bottom: var(--space-3xl);
    align-items: stretch;
}

.stat-card-modern {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(20px);
    border-radius: var(--radius-lg);
    padding: var(--space-xl);
    box-shadow: var(--shadow-lg);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    min-height: 120px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.stat-card-modern:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-xl);
    border-color: rgba(102, 126, 234, 0.3);
}

.stat-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--brand-primary), var(--brand-secondary));
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
}

.stat-header-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--space-md);
}

.stat-icon-modern {
    width: 40px;
    height: 40px;
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: var(--text-lg);
    box-shadow: var(--shadow-sm);
    position: relative;
    flex-shrink: 0;
}

.stat-icon-modern.primary {
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-primary-light));
}

.stat-icon-modern.success {
    background: linear-gradient(135deg, var(--brand-success), var(--brand-success-light));
}

.stat-icon-modern.warning {
    background: linear-gradient(135deg, var(--brand-warning), var(--brand-warning-light));
}

.stat-icon-modern.danger {
    background: linear-gradient(135deg, var(--brand-danger), var(--brand-danger-light));
}

.stat-label-modern {
    font-size: var(--text-xs);
    font-weight: var(--font-semibold);
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    text-align: right;
    line-height: var(--leading-tight);
    flex: 1;
    margin-left: var(--space-sm);
}

.stat-value-modern {
    font-size: var(--text-3xl);
    font-weight: var(--font-black);
    color: var(--text-color);
    line-height: var(--leading-none);
    margin: var(--space-sm) 0;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    background: linear-gradient(135deg, var(--text-color), var(--text-color-light));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-change-modern {
    display: flex;
    align-items: center;
    gap: var(--space-xs);
    font-size: var(--text-xs);
    font-weight: var(--font-medium);
    margin-top: auto;
}

.stat-change-modern.positive {
    color: var(--brand-success);
}

.stat-change-modern.negative {
    color: var(--brand-danger);
}

.revenue-toggle-modern {
    margin-top: var(--space-sm);
    display: flex;
    align-items: center;
    gap: var(--space-xs);
    padding: var(--space-xs) var(--space-sm);
    background: rgba(102, 126, 234, 0.1);
    border-radius: var(--radius-full);
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: var(--text-xs);
    align-self: flex-start;
}

.revenue-toggle-modern:hover {
    background: rgba(102, 126, 234, 0.15);
    transform: translateY(-1px);
}

/* Enhanced digit styling for better visibility */
.stat-value-enhanced {
    font-size: var(--text-4xl);
    font-weight: var(--font-black);
    color: var(--text-color);
    line-height: var(--leading-none);
    margin: var(--space-md) 0;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    font-feature-settings: 'tnum' 1;
    letter-spacing: -0.02em;
}

/* Compact stat card body layout */
.stat-body-compact {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
}

/* Number highlight effect */
.stat-number-highlight {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.04));
    border-radius: var(--radius-sm);
    padding: var(--space-sm);
    margin: var(--space-sm) 0;
    border: 1px solid rgba(102, 126, 234, 0.15);
    box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.5);
    text-align: center;
    transition: all 0.2s ease;
}

.stat-card-modern:hover .stat-number-highlight {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.12), rgba(118, 75, 162, 0.06));
    border-color: rgba(102, 126, 234, 0.25);
    transform: translateY(-1px);
}

/* Improved responsive text scaling */
.stat-responsive-text {
    font-size: clamp(var(--text-2xl), 4vw, var(--text-3xl));
    font-weight: var(--font-black);
    line-height: var(--leading-none);
}

/* Additional compact card enhancements */
.stat-card-modern {
    animation: fadeInUp 0.6s ease-out;
    will-change: transform;
}

.stat-card-modern:nth-child(odd) {
    animation-delay: 0.1s;
}

.stat-card-modern:nth-child(even) {
    animation-delay: 0.2s;
}

/* Improved number formatting */
.stat-value-modern {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    font-variant-numeric: tabular-nums;
    letter-spacing: -0.025em;
}

/* Enhanced grid responsiveness */
@media (min-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-xl);
    }
}

@media (min-width: 768px) and (max-width: 1199px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-lg);
    }
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--space-xl);
    margin-bottom: var(--space-4xl);
}

.action-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: var(--radius-xl);
    padding: var(--space-2xl);
    box-shadow: var(--shadow-lg);
    border: 1px solid rgba(255, 255, 255, 0.2);
    text-decoration: none;
    color: var(--text-color);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    text-align: center;
}

.action-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.5s ease;
}

.action-card:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: var(--shadow-xl);
    text-decoration: none;
    color: var(--text-color);
}

.action-card:hover::before {
    left: 100%;
}

.action-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: var(--text-lg);
    margin: 0 auto var(--space-lg);
    box-shadow: var(--shadow-md);
}

.action-title {
    font-size: var(--text-base);
    font-weight: var(--font-semibold);
    margin: 0;
    line-height: var(--leading-tight);
}

.content-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: var(--space-3xl);
    margin-bottom: var(--space-4xl);
}

.chart-card-modern {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: var(--radius-xl);
    padding: var(--space-3xl);
    box-shadow: var(--shadow-xl);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.chart-header-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--space-3xl);
    padding-bottom: var(--space-xl);
    border-bottom: 2px solid var(--surface-accent);
}

.chart-title-modern {
    font-size: var(--text-xl);
    font-weight: var(--font-bold);
    color: var(--text-color);
    display: flex;
    align-items: center;
    gap: var(--space-md);
}

.chart-title-modern i {
    color: var(--brand-primary);
}

.modern-btn {
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    color: white;
    border: none;
    border-radius: var(--radius-lg);
    padding: var(--space-md) var(--space-xl);
    font-weight: var(--font-semibold);
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: var(--shadow-md);
    font-size: var(--text-sm);
}

.modern-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    text-decoration: none;
    color: white;
}

.chart-container-modern {
    height: 350px;
    position: relative;
}

.sidebar-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: var(--radius-xl);
    padding: var(--space-3xl);
    box-shadow: var(--shadow-xl);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.sidebar-header {
    text-align: center;
    margin-bottom: var(--space-3xl);
}

.sidebar-title {
    font-size: var(--text-xl);
    font-weight: var(--font-bold);
    color: var(--text-color);
    margin: 0 0 var(--space-md);
}

.quick-stat {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--space-lg);
    margin-bottom: var(--space-lg);
    border-radius: var(--radius-lg);
    transition: all 0.2s ease;
}

.quick-stat:hover {
    transform: translateX(4px);
}

.quick-stat.primary {
    background: rgba(102, 126, 234, 0.1);
    border-left: 4px solid var(--brand-primary);
}

.quick-stat.success {
    background: rgba(16, 185, 129, 0.1);
    border-left: 4px solid var(--brand-success);
}

.quick-stat.warning {
    background: rgba(245, 158, 11, 0.1);
    border-left: 4px solid var(--brand-warning);
}

.quick-stat.danger {
    background: rgba(239, 68, 68, 0.1);
    border-left: 4px solid var(--brand-danger);
}

.quick-stat-label {
    font-weight: var(--font-semibold);
    color: var(--text-color);
    display: flex;
    align-items: center;
    gap: var(--space-sm);
}

.quick-stat-value {
    font-weight: var(--font-bold);
    font-size: var(--text-lg);
    color: var(--text-color);
}

.table-modern {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-xl);
    border: 1px solid rgba(255, 255, 255, 0.2);
    overflow: hidden;
}

.table-header {
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    color: white;
    padding: var(--space-2xl) var(--space-3xl);
}

.table-title {
    font-size: var(--text-xl);
    font-weight: var(--font-bold);
    margin: 0;
    display: flex;
    align-items: center;
    gap: var(--space-md);
}

.table-responsive-modern {
    overflow-x: auto;
}

.table-modern table {
    width: 100%;
    border-collapse: collapse;
}

.table-modern th,
.table-modern td {
    padding: var(--space-lg) var(--space-xl);
    text-align: left;
    border-bottom: 1px solid var(--border-color-light);
}

.table-modern th {
    background: var(--surface-accent);
    font-weight: var(--font-semibold);
    color: var(--text-color);
    font-size: var(--text-sm);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.table-modern tbody tr {
    transition: all 0.2s ease;
}

.table-modern tbody tr:hover {
    background: rgba(102, 126, 234, 0.05);
}

.badge-modern {
    padding: var(--space-xs) var(--space-md);
    border-radius: var(--radius-full);
    font-size: var(--text-xs);
    font-weight: var(--font-semibold);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.badge-success {
    background: rgba(16, 185, 129, 0.1);
    color: var(--brand-success);
}

.badge-info {
    background: rgba(59, 130, 246, 0.1);
    color: var(--brand-info);
}

.empty-state {
    text-align: center;
    padding: var(--space-5xl);
    color: var(--text-muted);
}

.empty-icon {
    font-size: var(--text-4xl);
    margin-bottom: var(--space-xl);
    opacity: 0.5;
}

/* Mobile Responsiveness */
@media (max-width: 1024px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .modern-dashboard {
        padding: var(--space-lg);
    }
    
    .welcome-hero {
        padding: var(--space-2xl);
    }
    
    .hero-title {
        font-size: var(--text-2xl);
        flex-direction: column;
        gap: var(--space-md);
    }
    
    .hero-icon {
        width: 48px;
        height: 48px;
        font-size: var(--text-lg);
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-md);
    }

    .stat-card-modern {
        padding: var(--space-lg);
        min-height: 100px;
    }

    .stat-value-modern {
        font-size: var(--text-2xl);
    }

    .stat-icon-modern {
        width: 36px;
        height: 36px;
        font-size: var(--text-base);
    }

    .stat-label-modern {
        font-size: var(--text-xs);
    }
    
    .actions-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-lg);
    }
    
    .action-card {
        padding: var(--space-lg);
    }
    
    .chart-card-modern,
    .sidebar-card {
        padding: var(--space-xl);
    }
    
    .chart-container-modern {
        height: 300px;
    }
    
    .table-modern {
        display: none;
    }
}

@media (max-width: 480px) {
    .actions-grid {
        grid-template-columns: 1fr;
        gap: var(--space-md);
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: var(--space-sm);
    }

    .stat-card-modern {
        padding: var(--space-md);
        min-height: 90px;
        border-radius: var(--radius-sm);
    }

    .stat-header-modern {
        margin-bottom: var(--space-sm);
    }

    .stat-icon-modern {
        width: 32px;
        height: 32px;
        font-size: var(--text-sm);
    }

    .stat-value-modern {
        font-size: var(--text-xl);
        margin: var(--space-xs) 0;
    }

    .stat-label-modern {
        font-size: 10px;
        letter-spacing: 0.05em;
    }

    .stat-change-modern {
        font-size: 10px;
        gap: 2px;
    }

    .hero-subtitle {
        font-size: var(--text-base);
    }

    .action-card {
        padding: var(--space-xl);
        min-height: 100px;
    }

    .action-icon {
        width: 40px;
        height: 40px;
        font-size: var(--text-base);
        margin-bottom: var(--space-md);
    }

    .action-title {
        font-size: var(--text-sm);
    }
}

/* Animation Keyframes */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.welcome-hero,
.stat-card-modern,
.action-card,
.chart-card-modern,
.sidebar-card,
.table-modern {
    animation: fadeInUp 0.8s ease-out;
}

.stat-card-modern:nth-child(1) { animation-delay: 0.1s; }
.stat-card-modern:nth-child(2) { animation-delay: 0.2s; }
.stat-card-modern:nth-child(3) { animation-delay: 0.3s; }
.stat-card-modern:nth-child(4) { animation-delay: 0.4s; }

.action-card:nth-child(1) { animation-delay: 0.5s; }
.action-card:nth-child(2) { animation-delay: 0.6s; }
.action-card:nth-child(3) { animation-delay: 0.7s; }
.action-card:nth-child(4) { animation-delay: 0.8s; }
.action-card:nth-child(5) { animation-delay: 0.9s; }

/* Enhanced Featured Action Section */
.featured-action-section {
    margin-bottom: var(--space-4xl);
}

.featured-action-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(255, 255, 255, 0.95));
    backdrop-filter: blur(25px);
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: var(--radius-xl);
    padding: var(--space-4xl);
    box-shadow: var(--shadow-2xl);
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    animation: fadeInUp 0.8s ease-out;
}

.featured-action-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 30px 60px -12px rgba(102, 126, 234, 0.25);
    border-color: var(--brand-primary);
}

.featured-content {
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: center;
    gap: var(--space-3xl);
    position: relative;
    z-index: 3;
}

.featured-icon-container {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.featured-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    border-radius: var(--radius-xl);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: var(--text-3xl);
    box-shadow: var(--shadow-xl);
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
}

.featured-action-card:hover .featured-icon {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
}

.icon-pulse-ring {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 100px;
    height: 100px;
    border: 3px solid var(--brand-primary);
    border-radius: 50%;
    opacity: 0.3;
    animation: pulse-ring 2s infinite;
}

@keyframes pulse-ring {
    0% {
        transform: translate(-50%, -50%) scale(0.8);
        opacity: 0.8;
    }
    50% {
        transform: translate(-50%, -50%) scale(1.1);
        opacity: 0.4;
    }
    100% {
        transform: translate(-50%, -50%) scale(1.3);
        opacity: 0;
    }
}

.featured-text {
    display: flex;
    flex-direction: column;
    gap: var(--space-md);
}

.featured-title {
    font-size: var(--text-3xl);
    font-weight: var(--font-extrabold);
    color: var(--text-color);
    margin: 0;
    line-height: var(--leading-tight);
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.featured-subtitle {
    font-size: var(--text-lg);
    color: var(--text-muted);
    font-weight: var(--font-medium);
    margin: 0;
    line-height: var(--leading-relaxed);
}

.featured-stats {
    display: flex;
    gap: var(--space-xl);
    margin-top: var(--space-md);
}

.stat-item {
    display: flex;
    align-items: center;
    gap: var(--space-sm);
    font-size: var(--text-sm);
    font-weight: var(--font-semibold);
    color: var(--brand-primary);
    background: rgba(102, 126, 234, 0.1);
    padding: var(--space-sm) var(--space-md);
    border-radius: var(--radius-full);
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.featured-btn {
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    color: white;
    text-decoration: none;
    padding: var(--space-xl) var(--space-3xl);
    border-radius: var(--radius-xl);
    font-weight: var(--font-bold);
    font-size: var(--text-lg);
    display: flex;
    align-items: center;
    gap: var(--space-md);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
    white-space: nowrap;
    border: 2px solid transparent;
}

.featured-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.6s ease;
}

.featured-btn:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    text-decoration: none;
    color: white;
    border-color: rgba(255, 255, 255, 0.3);
}

.featured-btn:hover::before {
    left: 100%;
}

.featured-btn:hover .btn-arrow {
    transform: translateX(5px);
}

.btn-arrow {
    transition: transform 0.3s ease;
}

.featured-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1;
    overflow: hidden;
    border-radius: var(--radius-xl);
}

.bg-gradient {
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.05) 50%, transparent 100%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-20px) rotate(180deg);
    }
}

/* Responsive Design for Featured Action */
@media (max-width: 1024px) {
    .featured-content {
        grid-template-columns: auto 1fr;
        grid-template-rows: auto auto;
        gap: var(--space-2xl);
    }

    .featured-btn {
        grid-column: 1 / -1;
        justify-self: center;
        width: fit-content;
    }
}

@media (max-width: 768px) {
    .featured-action-card {
        padding: var(--space-3xl);
        margin: 0 var(--space-lg);
    }

    .featured-content {
        grid-template-columns: 1fr;
        text-align: center;
        gap: var(--space-xl);
    }

    .featured-icon {
        width: 70px;
        height: 70px;
        font-size: var(--text-2xl);
    }

    .featured-title {
        font-size: var(--text-2xl);
    }

    .featured-subtitle {
        font-size: var(--text-base);
    }

    .featured-stats {
        justify-content: center;
        flex-wrap: wrap;
        gap: var(--space-md);
    }

    .stat-item {
        font-size: var(--text-xs);
        padding: var(--space-xs) var(--space-sm);
    }

    .featured-btn {
        padding: var(--space-lg) var(--space-2xl);
        font-size: var(--text-base);
        width: 100%;
        max-width: 280px;
        justify-content: center;
    }

    .icon-pulse-ring {
        width: 85px;
        height: 85px;
    }
}

@media (max-width: 480px) {
    .featured-action-card {
        margin: 0;
        padding: var(--space-2xl);
        border-radius: var(--radius-lg);
    }

    .featured-icon {
        width: 60px;
        height: 60px;
        font-size: var(--text-xl);
    }

    .featured-title {
        font-size: var(--text-xl);
    }

    .featured-stats {
        flex-direction: column;
        align-items: center;
        gap: var(--space-sm);
    }

    .stat-item {
        width: fit-content;
    }

    .featured-btn {
        padding: var(--space-md) var(--space-xl);
        font-size: var(--text-sm);
        gap: var(--space-sm);
    }

    .icon-pulse-ring {
        width: 75px;
        height: 75px;
    }

    .bg-gradient {
        width: 200px;
        height: 200px;
        top: -30%;
        right: -30%;
    }
}

/* Floating Action Button for Mobile */
.floating-action-btn {
    position: fixed;
    bottom: var(--space-3xl);
    right: var(--space-3xl);
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: var(--text-xl);
    text-decoration: none;
    box-shadow: var(--shadow-2xl);
    z-index: var(--z-fixed);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 3px solid rgba(255, 255, 255, 0.2);
}

.floating-action-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

.floating-action-btn::before {
    content: '';
    position: absolute;
    top: -3px;
    left: -3px;
    right: -3px;
    bottom: -3px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--brand-primary), var(--brand-secondary));
    z-index: -1;
    animation: pulse-ring 2s infinite;
}

@media (max-width: 768px) {
    .floating-action-btn {
        display: flex;
    }

    .featured-action-section {
        display: none;
    }
}

@media (max-width: 480px) {
    .floating-action-btn {
        width: 56px;
        height: 56px;
        bottom: var(--space-2xl);
        right: var(--space-2xl);
        font-size: var(--text-lg);
    }
}
</style>

<div class="modern-dashboard">
<div class="dashboard-wrapper">

<!-- Welcome Hero Section -->
<div class="welcome-hero">
    <div class="hero-content">
        <h1 class="hero-title">
            <div class="hero-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <?php echo t('super_sub_jersey_store'); ?>
        </h1>
        <p class="hero-subtitle"><?php echo t('dashboard_welcome_message'); ?></p>
    </div>
</div>

<!-- Dashboard Statistics -->
<div class="stats-grid">
    <?php
    // Get total products
    $total_products = 0;
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    if ($result) {
        $total_products = $result->fetch_assoc()['count'];
    }

    // Get total sales today
    $today_sales = 0;
    $today_revenue = 0;
    $result = $conn->query("SELECT COUNT(*) as count, COALESCE(SUM(total_price), 0) as revenue FROM sales WHERE DATE(sale_date) = CURDATE()");
    if ($result) {
        $row = $result->fetch_assoc();
        $today_sales = $row['count'];
        $today_revenue = $row['revenue'];
    }

    // Get low stock count
    $low_stock = 0;
    $result = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock_quantity <= 10");
    if ($result) {
        $low_stock = $result->fetch_assoc()['count'];
    }

    // Get total revenue this month
    $month_revenue = 0;
    $result = $conn->query("SELECT COALESCE(SUM(total_price), 0) as revenue FROM sales WHERE YEAR(sale_date) = YEAR(CURDATE()) AND MONTH(sale_date) = MONTH(CURDATE())");
    if ($result) {
        $month_revenue = $result->fetch_assoc()['revenue'];
    }
    ?>

    <div class="stat-card-modern">
        <div class="stat-header-modern">
            <div class="stat-icon-modern primary">
                <i class="fas fa-tshirt"></i>
            </div>
            <div class="stat-label-modern"><?php echo t('total_products'); ?></div>
        </div>
        <div class="stat-number-highlight">
            <div class="stat-value-modern stat-responsive-text"><?php echo number_format($total_products); ?></div>
        </div>
        <div class="stat-change-modern positive">
            <i class="fas fa-arrow-up"></i>
            <span><?php echo t('active_inventory'); ?></span>
        </div>
    </div>

    <div class="stat-card-modern">
        <div class="stat-header-modern">
            <div class="stat-icon-modern success">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-label-modern"><?php echo t('todays_sales'); ?></div>
        </div>
        <div class="stat-number-highlight">
            <div class="stat-value-modern stat-responsive-text"><?php echo number_format($today_sales); ?></div>
        </div>
        <div class="stat-change-modern positive">
            <i class="fas fa-arrow-up"></i>
            <span><?php echo t('sales_count'); ?></span>
        </div>
        <button class="revenue-toggle-modern" onclick="toggleRevenue('today')" title="Toggle Revenue View">
            <i class="fas fa-eye" id="today-toggle-icon"></i>
            <span><?php echo t('revenue'); ?>: </span>
            <span id="today-revenue" style="display: none;">TZS <?php echo number_format($today_revenue, 0); ?></span>
            <span id="today-hidden">***</span>
        </button>
    </div>

    <div class="stat-card-modern">
        <div class="stat-header-modern">
            <div class="stat-icon-modern <?php echo $low_stock > 5 ? 'danger' : 'success'; ?>">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-label-modern"><?php echo t('low_stock_alert'); ?></div>
        </div>
        <div class="stat-number-highlight">
            <div class="stat-value-modern stat-responsive-text"><?php echo number_format($low_stock); ?></div>
        </div>
        <div class="stat-change-modern <?php echo $low_stock > 5 ? 'negative' : 'positive'; ?>">
            <i class="fas <?php echo $low_stock > 5 ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
            <span><?php echo t('items_below_10'); ?></span>
        </div>
    </div>

    <div class="stat-card-modern">
        <div class="stat-header-modern">
            <div class="stat-icon-modern primary">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="stat-label-modern"><?php echo t('monthly_revenue'); ?></div>
        </div>
        <div class="stat-number-highlight">
            <div class="stat-value-modern stat-responsive-text">
                <span id="month-revenue" style="display: none;">TZS <?php echo number_format($month_revenue, 0); ?></span>
                <span id="month-hidden">***</span>
            </div>
        </div>
        <button class="revenue-toggle-modern" onclick="toggleRevenue('month')" title="Toggle Revenue View">
            <i class="fas fa-eye" id="month-toggle-icon"></i>
            <span><?php echo t('toggle_revenue'); ?></span>
        </button>
        <div class="stat-change-modern positive">
            <i class="fas fa-arrow-up"></i>
            <span><?php echo t('this_month'); ?></span>
        </div>
    </div>
</div>

<!-- Featured Action - Make Sale (Enhanced) -->
<div class="featured-action-section">
    <div class="featured-action-card">
        <div class="featured-content">
            <div class="featured-icon-container">
                <div class="featured-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="icon-pulse-ring"></div>
            </div>
            <div class="featured-text">
                <h3 class="featured-title"><?php echo t('new_sale'); ?></h3>
                <p class="featured-subtitle">Process customer orders quickly and efficiently</p>
                <div class="featured-stats">
                    <span class="stat-item">
                        <i class="fas fa-clock"></i>
                        Fast Checkout
                    </span>
                    <span class="stat-item">
                        <i class="fas fa-mobile-alt"></i>
                        Mobile Ready
                    </span>
                </div>
            </div>
            <a href="sales/make_sale.php" class="featured-btn">
                <span class="btn-text">Make Sale Now</span>
                <i class="fas fa-arrow-right btn-arrow"></i>
            </a>
        </div>
        <div class="featured-background">
            <div class="bg-gradient"></div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="actions-grid">
    <a href="products/add_product.php" class="action-card">
        <div class="action-icon">
            <i class="fas fa-plus-circle"></i>
        </div>
        <h3 class="action-title"><?php echo t('add_product'); ?></h3>
    </a>
    <a href="stock/add_stock.php" class="action-card">
        <div class="action-icon">
            <i class="fas fa-boxes"></i>
        </div>
        <h3 class="action-title"><?php echo t('add_stock'); ?></h3>
    </a>
    <a href="suppliers/add_supplier.php" class="action-card">
        <div class="action-icon">
            <i class="fas fa-truck"></i>
        </div>
        <h3 class="action-title"><?php echo t('add_supplier'); ?></h3>
    </a>
    <a href="reports/reports.php" class="action-card">
        <div class="action-icon">
            <i class="fas fa-chart-line"></i>
        </div>
        <h3 class="action-title"><?php echo t('view_reports'); ?></h3>
    </a>
</div>

<!-- Main Content Grid -->
<div class="content-grid">
    <!-- Sales Chart -->
    <div class="chart-card-modern">
        <div class="chart-header-modern">
            <h3 class="chart-title-modern">
                <i class="fas fa-chart-area"></i>
                <?php echo t('sales_overview_7_days'); ?>
            </h3>
            <a href="sales/sales_history.php" class="modern-btn"><?php echo t('view_details'); ?></a>
        </div>
        <div class="chart-container-modern">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- Quick Stats Sidebar -->
    <div class="sidebar-card">
        <div class="sidebar-header">
            <h3 class="sidebar-title">
                <i class="fas fa-info-circle"></i> <?php echo t('quick_stats'); ?>
            </h3>
        </div>
        
        <div class="quick-stat primary">
            <div class="quick-stat-label">
                <i class="fas fa-calendar-day"></i>
                <?php echo t('todays_orders'); ?>
            </div>
            <div class="quick-stat-value">
                <?php echo number_format($today_sales); ?>
            </div>
        </div>
        
        <div class="quick-stat success">
            <div class="quick-stat-label">
                <i class="fas fa-box"></i>
                <?php echo t('total_products'); ?>
            </div>
            <div class="quick-stat-value">
                <?php echo number_format($total_products); ?>
            </div>
        </div>
        
        <div class="quick-stat <?php echo $low_stock > 5 ? 'danger' : 'success'; ?>">
            <div class="quick-stat-label">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo t('low_stock_items'); ?>
            </div>
            <div class="quick-stat-value">
                <?php echo number_format($low_stock); ?>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: var(--space-3xl);">
            <a href="reports/reports.php" class="modern-btn">
                <i class="fas fa-chart-line"></i>
                <?php echo t('detailed_reports'); ?>
            </a>
        </div>
    </div>
</div>

<!-- Recent Sales Table - Hidden on Mobile -->
<div class="table-modern">
    <div class="table-header">
        <h3 class="table-title">
            <i class="fas fa-chart-line"></i>
            <?php echo t('recent_sales_activity'); ?>
        </h3>
        <a href="sales/sales_history.php" class="modern-btn"><?php echo t('view_all_sales'); ?></a>
    </div>
    <div class="table-responsive-modern">
        <table>
            <thead>
                <tr>
                    <th><?php echo t('product'); ?></th>
                    <th><?php echo t('quantity'); ?></th>
                    <th><?php echo t('total_amount'); ?></th>
                    <th><?php echo t('date_time'); ?></th>
                    <th><?php echo t('payment_method'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->query("
                    SELECT s.*, p.name 
                    FROM sales s 
                    JOIN products p ON s.product_id = p.product_id 
                    ORDER BY s.sale_date DESC 
                    LIMIT 8
                ");
                
                if ($stmt->num_rows > 0):
                    while ($row = $stmt->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <span class="badge-modern badge-info"><?php echo number_format($row['quantity']); ?></span>
                    </td>
                    <td>
                        <strong>TZS <?php echo number_format($row['total_price'], 0); ?></strong>
                    </td>
                    <td><?php echo date('M j, g:i A', strtotime($row['sale_date'])); ?></td>
                    <td>
                        <span class="badge-modern badge-success"><?php echo htmlspecialchars($row['payment_method']); ?></span>
                    </td>
                </tr>
                <?php 
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div><?php echo t('no_sales_recorded'); ?></div>
                            <small><?php echo t('start_first_sale'); ?></small>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
</div>

<!-- Floating Action Button for Mobile -->
<a href="sales/make_sale.php" class="floating-action-btn" title="Make Sale">
    <i class="fas fa-shopping-cart"></i>
</a>

<script>
// Modern Revenue Toggle Functionality
function toggleRevenue(type) {
    const revenueElement = document.getElementById(type + '-revenue');
    const hiddenElement = document.getElementById(type + '-hidden');
    const iconElement = document.getElementById(type + '-toggle-icon');
    
    const isVisible = revenueElement.style.display !== 'none';
    
    if (isVisible) {
        revenueElement.style.display = 'none';
        hiddenElement.style.display = 'inline';
        iconElement.classList.remove('fa-eye-slash');
        iconElement.classList.add('fa-eye');
        localStorage.setItem(type + 'RevenueVisible', 'false');
    } else {
        revenueElement.style.display = 'inline';
        hiddenElement.style.display = 'none';
        iconElement.classList.remove('fa-eye');
        iconElement.classList.add('fa-eye-slash');
        localStorage.setItem(type + 'RevenueVisible', 'true');
    }
}

// Enhanced Chart Configuration for Modern Design

// Modern Sales Chart Configuration
const salesData = {
    labels: [],
    datasets: [{
        label: '<?php echo t('daily_sales'); ?>',
        data: [],
        borderColor: '#667eea',
        backgroundColor: 'rgba(102, 126, 234, 0.1)',
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#667eea',
        pointBorderColor: '#ffffff',
        pointBorderWidth: 3,
        pointRadius: 8,
        pointHoverRadius: 10,
        pointHoverBackgroundColor: '#667eea',
        pointHoverBorderColor: '#ffffff',
        pointHoverBorderWidth: 4,
        shadowOffsetX: 0,
        shadowOffsetY: 4,
        shadowBlur: 10,
        shadowColor: 'rgba(102, 126, 234, 0.3)'
    }]
};

// Get sales data for the last 7 days
<?php
$salesChartData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $dateLabel = date('M j', strtotime("-$i days"));
    
    $result = $conn->query("SELECT COUNT(*) as count FROM sales WHERE DATE(sale_date) = '$date'");
    $count = $result ? $result->fetch_assoc()['count'] : 0;
    
    $salesChartData[] = ['date' => $dateLabel, 'count' => $count];
}
echo "const salesChartDataFromPHP = " . json_encode($salesChartData) . ";\n";
?>

salesData.labels = salesChartDataFromPHP.map(item => item.date);
salesData.datasets[0].data = salesChartDataFromPHP.map(item => item.count);

const salesConfig = {
    type: 'line',
    data: salesData,
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    padding: 20,
                    font: {
                        size: 14,
                        weight: '600',
                        family: 'Segoe UI, system-ui, sans-serif'
                    },
                    color: '#374151',
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                titleColor: '#1f2937',
                bodyColor: '#374151',
                borderColor: '#667eea',
                borderWidth: 2,
                cornerRadius: 12,
                displayColors: false,
                padding: 16,
                titleFont: {
                    size: 14,
                    weight: '600'
                },
                bodyFont: {
                    size: 13,
                    weight: '500'
                },
                callbacks: {
                    label: function(context) {
                        return `<?php echo t('sales'); ?>: ${context.parsed.y}`;
                    }
                }
            }
        },
        scales: {
            x: {
                display: true,
                grid: {
                    display: false
                },
                ticks: {
                    font: {
                        size: 12,
                        weight: '500',
                        family: 'Segoe UI, system-ui, sans-serif'
                    },
                    color: '#6b7280',
                    padding: 10
                },
                border: {
                    display: false
                }
            },
            y: {
                display: true,
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                    lineWidth: 1
                },
                ticks: {
                    font: {
                        size: 12,
                        weight: '500',
                        family: 'Segoe UI, system-ui, sans-serif'
                    },
                    color: '#6b7280',
                    precision: 0,
                    padding: 10
                },
                border: {
                    display: false
                }
            }
        },
        interaction: {
            intersect: false,
            mode: 'index'
        },
        elements: {
            point: {
                hoverRadius: 10
            },
            line: {
                borderCapStyle: 'round',
                borderJoinStyle: 'round'
            }
        },
        animation: {
            duration: 2000,
            easing: 'easeInOutQuart'
        }
    }
};

// Initialize chart when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, salesConfig);
    
    // Load revenue visibility from localStorage
    const todayRevenueVisible = localStorage.getItem('todayRevenueVisible') === 'true';
    const monthRevenueVisible = localStorage.getItem('monthRevenueVisible') === 'true';
    
    if (todayRevenueVisible) {
        toggleRevenue('today');
    }
    
    if (monthRevenueVisible) {
        toggleRevenue('month');
    }
    
    // Set default localStorage value if not set
    if (!todayRevenueVisible) {
        localStorage.setItem('todayRevenueVisible', 'false');
    }
    
    if (!monthRevenueVisible) {
        localStorage.setItem('monthRevenueVisible', 'false');
    }
});

// Add CSS classes for touch feedback
const style = document.createElement('style');
style.textContent = `
    .touch-active {
        transform: scale(0.98) !important;
        transition: transform 0.1s ease !important;
    }
    
    @media (max-width: 768px) {
        .stat-card.touch-active {
            transform: scale(0.97) translateY(1px) !important;
        }
        
        .action-btn.touch-active {
            transform: scale(0.95) !important;
        }
        
        .card.touch-active {
            transform: scale(0.99) !important;
        }
    }
    
    @media (max-width: 480px) {
        .touch-active {
            transform: scale(0.96) !important;
        }
        
        .action-btn.touch-active {
            transform: scale(0.93) !important;
        }
    }
`;
document.head.appendChild(style);

// Add real-time updates (optional)
setInterval(() => {
    // You can add AJAX calls here to update the charts with real-time data
    // For now, we'll just refresh the page every 5 minutes
    // location.reload();
}, 300000); // 5 minutes
</script>

<?php include 'includes/footer.php'; ?>