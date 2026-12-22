<x-app2-layout>


<style>
/* =====================================================
   MY EXAMINATION RESULTS
   PREMIUM RESPONSIVE DESIGN
   HTML UNCHANGED
===================================================== */

/* Main page */
.py-8 {
    width: 100% !important;
    max-width: 100% !important;
    padding: 35px 22px !important;
    overflow-x: hidden !important;
    box-sizing: border-box !important;
}

/* Main container - control excessive width */
.py-8 > .max-w-7xl {
    width: 100% !important;
    max-width: 1080px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    box-sizing: border-box !important;
}

/* Main table wrapper */
.py-8 .bg-white.shadow-sm.rounded-lg.overflow-hidden {
    width: 100% !important;
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 18px !important;
    box-shadow: 0 8px 28px rgba(15,23,42,.07) !important;
    overflow: hidden !important;
}

/* Table heading section */
.py-8 .p-6.border-b {
    padding: 23px 26px !important;
    background: linear-gradient(135deg,#f8fafc,#eff6ff) !important;
    border-bottom: 1px solid #e2e8f0 !important;
}

.py-8 .p-6.border-b h3 {
    color: #0f172a !important;
    font-size: 19px !important;
    font-weight: 800 !important;
    letter-spacing: .2px !important;
}


/* Center exam information block */
.py-8 > div:first-child {
    text-align: center !important;
}

.py-8 > div:first-child h1,
.py-8 > div:first-child h2,
.py-8 > div:first-child h3,
.py-8 > div:first-child p {
    text-align: center !important;
}

/* Center exam details and submission information */
.py-8 > div:first-child .flex {
    justify-content: center !important;
    align-items: center !important;
}


/* Desktop action buttons */
@media (min-width: 768px) {

    .py-8 a,
    .py-8 button {
        transition: all 0.25s ease !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        letter-spacing: 0.2px !important;
    }

    .py-8 a:hover,
    .py-8 button:hover {
        transform: translateY(-2px) !important;
        filter: brightness(1.12) !important;
        box-shadow: 0 6px 18px rgba(0, 180, 255, 0.18) !important;
    }

    .py-8 a:active,
    .py-8 button:active {
        transform: translateY(0) !important;
    }
}
/* Table */
.py-8 table {
    width: 100% !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    table-layout: auto !important;
}

/* Table headings */
.py-8 table thead {
    background: #f1f5f9 !important;
}

.py-8 table thead th {
    padding: 17px 18px !important;
    color: #64748b !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: .8px !important;
    white-space: nowrap !important;
    border-bottom: 1px solid #e2e8f0 !important;
}

/* Table cells */
.py-8 table tbody td {
    padding: 19px 18px !important;
    color: #334155 !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    line-height: 1.6 !important;
    border-bottom: 1px solid #f1f5f9 !important;
    vertical-align: middle !important;
}

/* Alternating rows */
.py-8 table tbody tr:nth-child(even) {
    background: #f8fafc !important;
}

/* Hover */
.py-8 table tbody tr {
    transition: background .2s ease !important;
}

.py-8 table tbody tr:hover {
    background: #eff6ff !important;
}

/* Examination name */
.py-8 table tbody td:first-child {
    color: #0f172a !important;
    font-weight: 750 !important;
    min-width: 160px !important;
}

/* Exam code */
.py-8 table tbody td:nth-child(3) {
    color: #2563eb !important;
    font-weight: 750 !important;
    letter-spacing: .4px !important;
}

/* Submission count */
.py-8 table tbody td:nth-child(4) {
    color: #0f766e !important;
    font-weight: 800 !important;
    font-size: 14px !important;
}

/* View Results button */
.py-8 table tbody td:last-child a {
    display: inline-flex !important;
    justify-content: center !important;
    align-items: center !important;
    padding: 9px 15px !important;
    min-height: 38px !important;
    border-radius: 9px !important;
    background: #eff6ff !important;
    color: #2563eb !important;
    border: 1px solid #bfdbfe !important;
    font-size: 12px !important;
    font-weight: 750 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    transition: all .2s ease !important;
}

.py-8 table tbody td:last-child a:hover {
    background: #2563eb !important;
    color: #ffffff !important;
    border-color: #2563eb !important;
    transform: translateY(-2px) !important;
}

/* Center table headings and cell content on all screen sizes */
.py-8 table thead th,
.py-8 table tbody td {
    text-align: center !important;
}

/* Center action links */
.py-8 table tbody td:last-child > div {
    justify-content: center !important;
}

/* Pagination */
.py-8 .p-4 {
    padding: 18px 22px !important;
    background: #ffffff !important;
    border-top: 1px solid #f1f5f9 !important;
    overflow-x: auto !important;
}

/* Empty state */
.py-8 .bg-white.p-8.rounded-lg.shadow-sm.text-center {
    padding: 48px 24px !important;
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 18px !important;
    box-shadow: 0 8px 28px rgba(15,23,42,.05) !important;
}

.py-8 .bg-white.p-8 h3 {
    color: #0f172a !important;
    font-weight: 800 !important;
}

.py-8 .bg-white.p-8 p {
    color: #64748b !important;
    line-height: 1.7 !important;
}

/* =====================================================
   DARK MODE
===================================================== */

html[data-theme="dark"] .py-8 .bg-white.shadow-sm.rounded-lg.overflow-hidden {
    background: #0c192b !important;
    border-color: #263d58 !important;
    box-shadow: 0 12px 35px rgba(0,0,0,.25) !important;
}

html[data-theme="dark"] .py-8 .p-6.border-b {
    background: linear-gradient(135deg,#10243d,#142e4c) !important;
    border-color: #29415e !important;
}

html[data-theme="dark"] .py-8 .p-6.border-b h3 {
    color: #f1f5f9 !important;
}

html[data-theme="dark"] .py-8 table thead {
    background: #172b43 !important;
}

html[data-theme="dark"] .py-8 table thead th {
    color: #94a3b8 !important;
    border-color: #29415e !important;
}

html[data-theme="dark"] .py-8 table tbody td {
    color: #cbd5e1 !important;
    border-color: #263b54 !important;
}

html[data-theme="dark"] .py-8 table tbody tr,
html[data-theme="dark"] .py-8 table tbody tr:nth-child(even) {
    background: #0f1e32 !important;
}

html[data-theme="dark"] .py-8 table tbody tr:hover {
    background: #1a304a !important;
}

html[data-theme="dark"] .py-8 table tbody td:first-child {
    color: #f1f5f9 !important;
}

html[data-theme="dark"] .py-8 table tbody td:nth-child(3) {
    color: #67e8f9 !important;
}

html[data-theme="dark"] .py-8 table tbody td:nth-child(4) {
    color: #6ee7b7 !important;
}

html[data-theme="dark"] .py-8 table tbody td:last-child a {
    background: rgba(37,99,235,.18) !important;
    color: #93c5fd !important;
    border-color: rgba(96,165,250,.3) !important;
}

html[data-theme="dark"] .py-8 table tbody td:last-child a:hover {
    background: #2563eb !important;
    color: #ffffff !important;
}

html[data-theme="dark"] .py-8 .p-4 {
    background: #0c192b !important;
    border-color: #263b54 !important;
}

html[data-theme="dark"] .py-8 .bg-white.p-8.rounded-lg.shadow-sm.text-center {
    background: #0f1e32 !important;
    border-color: #29415e !important;
}

html[data-theme="dark"] .py-8 .bg-white.p-8 h3 {
    color: #f1f5f9 !important;
}

html[data-theme="dark"] .py-8 .bg-white.p-8 p {
    color: #94a3b8 !important;
}

/* =====================================================
   MOBILE - TABLE TO EXAMINATION CARDS
===================================================== */

@media (max-width: 767px) {

    .py-8 {
        padding: 22px 13px !important;
    }

    .py-8 > .max-w-7xl {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
    }

    /* Main wrapper */
    .py-8 .bg-white.shadow-sm.rounded-lg.overflow-hidden {
        border-radius: 15px !important;
    }

    /* Section heading */
    .py-8 .p-6.border-b {
        padding: 18px !important;
    }

    .py-8 .p-6.border-b h3 {
        font-size: 17px !important;
    }

    /* Remove horizontal scrolling */
    .py-8 .overflow-x-auto {
        overflow-x: visible !important;
    }

    /* Hide table headings */
    .py-8 table thead {
        display: none !important;
    }

    /* Transform table into cards */
    .py-8 table,
    .py-8 table tbody {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    .py-8 table tbody {
        padding: 11px !important;
    }

    .py-8 table tbody tr {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        min-width: 0 !important;
        padding: 12px 14px !important;
        margin-bottom: 12px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 13px !important;
        background: #ffffff !important;
        box-shadow: 0 3px 12px rgba(15,23,42,.05) !important;
        overflow: hidden !important;
    }

    .py-8 table tbody tr:last-child {
        margin-bottom: 0 !important;
    }

    /* Individual fields */
    .py-8 table tbody td {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 10px !important;
        width: 100% !important;
        min-width: 0 !important;
        padding: 10px 0 !important;
        border: none !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 13px !important;
        text-align: right !important;
        overflow-wrap: anywhere !important;
    }

  /* =====================================================
   MOBILE FIELD LABELS - STUDENT EXAMINATION RESULTS
===================================================== */

.py-8 table tbody td:nth-child(1)::before {
    content: "STUDENT" !important;
}

.py-8 table tbody td:nth-child(2)::before {
    content: "ROLL" !important;
}

.py-8 table tbody td:nth-child(3)::before {
    content: "MARKS" !important;
}

.py-8 table tbody td:nth-child(4)::before {
    content: "SUBMITTED AT" !important;
}

.py-8 table tbody td:nth-child(5)::before {
    content: "ACTION" !important;
}

    .py-8 table tbody td::before {
        flex: 0 0 85px !important;
        color: #64748b !important;
        font-size: 9px !important;
        font-weight: 800 !important;
        letter-spacing: .5px !important;
        text-align: left !important;
    }

    /* Examination name */
    .py-8 table tbody td:first-child {
        color: #0f172a !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        min-width: 0 !important;
    }

    /* Exam code */
    .py-8 table tbody td:nth-child(3) {
        color: #2563eb !important;
        font-weight: 750 !important;
    }

    /* Submission count */
    .py-8 table tbody td:nth-child(4) {
        color: #0f766e !important;
        font-size: 13px !important;
        font-weight: 800 !important;
    }

    /* Action */
    .py-8 table tbody td:last-child {
        border-bottom: none !important;
        padding-top: 12px !important;
        padding-bottom: 2px !important;
    }

    .py-8 table tbody td:last-child a {
        padding: 8px 13px !important;
        min-height: 35px !important;
        font-size: 12px !important;
    }
    

    /* Dark mode mobile cards - dark backgrounds */
    html[data-theme="dark"] .py-8 table tbody tr,
    html[data-theme="dark"] .py-8 table tbody tr:nth-child(even) {
        background: #0f1e32 !important;
        border-color: #29415e !important;
        box-shadow: 0 4px 15px rgba(0,0,0,.2) !important;
    }

    html[data-theme="dark"] .py-8 table tbody tr:hover {
        background: #1a304a !important;
    }

    html[data-theme="dark"] .py-8 table tbody td {
        color: #cbd5e1 !important;
        border-bottom-color: #29415e !important;
    }

    html[data-theme="dark"] .py-8 table tbody td::before {
        color: #94a3b8 !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:first-child {
        color: #ffffff !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:nth-child(3) {
        color: #67e8f9 !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:nth-child(4) {
        color: #6ee7b7 !important;
    }

    html[data-theme="dark"] .py-8 table tbody td:last-child a {
        color: #93c5fd !important;
        background: rgba(37,99,235,.18) !important;
        border-color: rgba(96,165,250,.3) !important;
    }

    /* Pagination */
    .py-8 .p-4 {
        padding: 13px 8px !important;
    }

    /* Empty state */
    .py-8 .bg-white.p-8.rounded-lg.shadow-sm.text-center {
        padding: 30px 16px !important;
    }

    .py-8 .bg-white.p-8 p {
        font-size: 13px !important;
    }
}

/* =====================================================
   EXTRA-SMALL PHONES
===================================================== */

@media (max-width: 380px) {

    .py-8 {
        padding-left: 9px !important;
        padding-right: 9px !important;
    }

    .py-8 table tbody tr {
        padding: 10px 11px !important;
    }

    .py-8 table tbody td::before {
        flex-basis: 75px !important;
        font-size: 9px !important;
    }

    .py-8 table tbody td {
        gap: 7px !important;
        font-size: 12px !important;
    }
}

/* Reduced motion accessibility */
@media (prefers-reduced-motion: reduce) {
    .py-8 * {
        transition: none !important;
        animation: none !important;
    }
}




/* =====================================================
   PREMIUM GREEN AUTO-GRADING PROGRESS BAR
===================================================== */

#autoGradeAllProgressPanel {
    padding: 23px !important;
    margin-top: 22px !important;
    border-radius: 17px !important;
    background: linear-gradient(
        135deg,
        #f0fdf4,
        #ecfdf5,
        #f0fdfa
    ) !important;
    border: 1px solid #bbf7d0 !important;
    box-shadow: 0 8px 25px rgba(22, 163, 74, 0.10) !important;
    overflow: hidden !important;
}

/* Progress message */
#autoGradeAllProgressMessage {
    color: #166534 !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    line-height: 1.6 !important;
}

/* Percentage */
#autoGradeAllProgressPercent {
    color: #15803d !important;
    font-size: 21px !important;
    font-weight: 900 !important;
    min-width: 55px !important;
    text-align: right !important;
    font-variant-numeric: tabular-nums !important;
}

/* Thick progress track */
#autoGradeAllProgressPanel > div:last-child {
    width: 100% !important;
    height: 23px !important;
    margin-top: 15px !important;
    border-radius: 50px !important;
    background: #d1fae5 !important;
    border: 1px solid #a7f3d0 !important;
    box-shadow: inset 0 2px 5px rgba(6, 78, 59, 0.13) !important;
    overflow: hidden !important;
}

/* Green progress fill */
#autoGradeAllProgressBar {
    position: relative !important;
    display: block !important;
    height: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    border-radius: 50px !important;

    background: linear-gradient(
        90deg,
        #15803d,
        #16a34a,
        #22c55e,
        #4ade80
    ) !important;

    box-shadow: 0 0 12px rgba(34, 197, 94, 0.35) !important;
    overflow: hidden !important;
    transition: none !important;
}

/* Subtle moving highlight */
#autoGradeAllProgressBar::after {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    left: -40% !important;
    width: 35% !important;
    height: 100% !important;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.55),
        transparent
    ) !important;
    transform: skewX(-20deg) !important;
    animation: greenProgressShine 2s linear infinite !important;
}

@keyframes greenProgressShine {
    from { left: -40%; }
    to { left: 120%; }
}

/* Dark mode */
html[data-theme="dark"] #autoGradeAllProgressPanel {
    background: linear-gradient(
        135deg,
        #102b23,
        #103629,
        #102b27
    ) !important;
    border-color: #166534 !important;
    box-shadow: 0 10px 28px rgba(0,0,0,.25) !important;
}

html[data-theme="dark"] #autoGradeAllProgressMessage {
    color: #bbf7d0 !important;
}

html[data-theme="dark"] #autoGradeAllProgressPercent {
    color: #4ade80 !important;
}

html[data-theme="dark"] #autoGradeAllProgressPanel > div:last-child {
    background: #142b25 !important;
    border-color: #285b42 !important;
}

/* Mobile */
@media (max-width: 767px) {
    #autoGradeAllProgressPanel {
        padding: 17px !important;
    }

    #autoGradeAllProgressPanel > div:last-child {
        height: 19px !important;
    }

    #autoGradeAllProgressPercent {
        font-size: 19px !important;
    }
}


/* =====================================================
   PREMIUM LARGE ACTION BUTTONS
   AUTO MARK ALL + COMBINED RESULT
===================================================== */

/* Common button styling */
#autoGradeAllForm button,
.py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"] {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;

    width: 100% !important;
    max-width: 390px !important;
    min-height: 60px !important;

    padding: 17px 30px !important;
    border-radius: 14px !important;

    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 900 !important;
    letter-spacing: .5px !important;
    text-align: center !important;
    text-decoration: none !important;

    border: 1px solid rgba(255,255,255,.2) !important;

    cursor: pointer !important;
    transition: all .25s ease !important;
}

/* AUTO MARK ALL - PREMIUM PURPLE */
#autoGradeAllForm button {
    background: linear-gradient(
        135deg,
        #9333ea,
        #7c3aed,
        #5b21b6
    ) !important;

    box-shadow:
        0 7px 22px rgba(124,58,237,.35),
        inset 0 1px 0 rgba(255,255,255,.2) !important;
}

/* DOWNLOAD COMBINED RESULT - PREMIUM BLUE */
.py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"] {
    background: linear-gradient(
        135deg,
        #0ea5e9,
        #087cff,
        #0752c7
    ) !important;

    box-shadow:
        0 7px 22px rgba(0,120,255,.3),
        inset 0 1px 0 rgba(255,255,255,.2) !important;
}

/* Hover effects */
@media (hover: hover) {

    #autoGradeAllForm button:hover:not(:disabled) {
        transform: translateY(-3px) !important;
        filter: brightness(1.15) !important;

        box-shadow:
            0 12px 30px rgba(124,58,237,.45) !important;
    }

    .py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"]:hover {
        transform: translateY(-3px) !important;
        filter: brightness(1.15) !important;

        box-shadow:
            0 12px 30px rgba(0,120,255,.4) !important;
    }
}

/* Disabled grading button */
#autoGradeAllForm button:disabled {
    opacity: .75 !important;
    cursor: wait !important;
    transform: none !important;
}

/* Mobile layout */
@media (max-width: 767px) {

    #autoGradeAllForm {
        display: block !important;
        width: 100% !important;
        margin-top: 15px !important;
    }

    #autoGradeAllForm button,
    .py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"] {
        width: 100% !important;
        max-width: 100% !important;
        min-height: 58px !important;

        padding: 15px 18px !important;
        font-size: 15px !important;
        border-radius: 13px !important;
    }

    .py-8 > .max-w-7xl > .bg-white.p-6 > .mt-5 {
        width: 100% !important;
    }
}

/* Dark theme button refinement */
html[data-theme="dark"] #autoGradeAllForm button {
    border-color: rgba(192,132,252,.4) !important;
}

html[data-theme="dark"] .py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"] {
    border-color: rgba(125,211,252,.4) !important;
}



/* =====================================================
   MOBILE - EXTRA LARGE ACTION BUTTONS
===================================================== */

@media (max-width: 767px) {

    /* Auto Mark All form */
    #autoGradeAllForm {
        display: block !important;
        width: 100% !important;
        margin: 18px 0 22px !important;
    }

    /* Both buttons */
    #autoGradeAllForm button,
    .py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"] {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;

        min-height: 66px !important;
        padding: 18px 16px !important;

        justify-content: center !important;
        align-items: center !important;

        font-size: 16px !important;
        font-weight: 900 !important;
        letter-spacing: .6px !important;

        border-radius: 15px !important;
        text-align: center !important;
    }

    /* Purple Auto Mark button */
    #autoGradeAllForm button {
        background: linear-gradient(
            135deg,
            #a855f7,
            #7c3aed,
            #5b21b6
        ) !important;

        box-shadow:
            0 7px 22px rgba(124,58,237,.35),
            inset 0 1px 0 rgba(255,255,255,.2) !important;
    }

    /* Blue Download button */
    .py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"] {
        background: linear-gradient(
            135deg,
            #38bdf8,
            #087cff,
            #0752c7
        ) !important;

        box-shadow:
            0 7px 22px rgba(0,120,255,.35),
            inset 0 1px 0 rgba(255,255,255,.2) !important;
    }

    /* Touch feedback */
    #autoGradeAllForm button:active,
    .py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"]:active {
        transform: scale(.98) !important;
        filter: brightness(1.12) !important;
    }

    /* Space around download section */
    .py-8 > .max-w-7xl > .bg-white.p-6 > .mt-5 {
        width: 100% !important;
        margin-top: 22px !important;
    }
}

/* Extra-small phones */
@media (max-width: 380px) {

    #autoGradeAllForm button,
    .py-8 > .max-w-7xl > .bg-white.p-6 a[href*="combined-pdf"] {
        min-height: 62px !important;
        font-size: 14px !important;
        padding: 15px 10px !important;
    }
}



/* =====================================================
   MOBILE - BACK TO RESULTS DASHBOARD BUTTON
===================================================== */

@media (max-width: 767px) {

    .py-8 > .max-w-7xl > .mt-6 a {
        display: flex !important;
        width: 100% !important;
        min-height: 58px !important;

        justify-content: center !important;
        align-items: center !important;

        padding: 15px 16px !important;

        background: linear-gradient(
            135deg,
            #164e91,
            #087cff,
            #0752c7
        ) !important;

        color: #ffffff !important;
        border: 1px solid rgba(125,211,252,.4) !important;
        border-radius: 14px !important;

        font-size: 14px !important;
        font-weight: 900 !important;
        letter-spacing: .4px !important;

        text-align: center !important;
        text-decoration: none !important;

        box-shadow:
            0 7px 20px rgba(0,120,255,.25),
            inset 0 1px 0 rgba(255,255,255,.15) !important;

        transition: all .2s ease !important;
    }

    .py-8 > .max-w-7xl > .mt-6 a:active {
        transform: scale(.98) !important;
        filter: brightness(1.15) !important;
    }
}

/* Desktop refinement */
@media (min-width: 768px) {

    .py-8 > .max-w-7xl > .mt-6 a {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;

        min-height: 46px !important;
        padding: 11px 20px !important;

        background: linear-gradient(
            135deg,
            #164e91,
            #087cff
        ) !important;

        color: #ffffff !important;
        border-radius: 11px !important;
        font-weight: 800 !important;
        text-decoration: none !important;

        box-shadow: 0 5px 16px rgba(0,120,255,.2) !important;
    }
}



</style>





    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Examination Results
        </h2>
    </x-slot>
    <br>
    <br>


    @if(session('success'))
    <div class="mb-5 p-4 rounded-xl text-green-300 text-center"
         style="background:rgba(16,185,129,.12); border:1px solid rgba(16,185,129,.3);">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-5 p-4 rounded-xl text-red-300 text-center"
         style="background:rgba(239,68,68,.12); border:1px solid rgba(239,68,68,.3);">
        {{ session('error') }}
    </div>
@endif

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-sm mb-6">

                <h3 class="text-xl font-bold">
                    {{ $exam->exam_name }}
                </h3>

                <p class="text-gray-600 mt-1">
                    Batch: {{ $exam->batch_name }}
                </p>

                <p class="text-gray-600">
                    Exam Code: {{ $exam->exam_code }}
                </p>

                <p class="text-gray-600">
                    Total Submissions: {{ $submissions->total() }}
                </p>


                <br>
                <br>



<form
    id="autoGradeAllForm"
    action="{{ route('teacher.results.auto-grade-all', $exam->id) }}"
    method="POST"
    class="inline-block mt-5"
>
    @csrf

    <button
        type="submit"
        class="inline-block px-6 py-3 rounded-lg text-white font-bold"
        style="
            background:linear-gradient(135deg,#7c3aed,#5425b5);
            box-shadow:0 4px 15px rgba(124,58,237,.3);
            border:none;
            cursor:pointer;
        "
    >
        Auto Mark All
    </button>
</form>


<br>

<div id="autoGradeAllProgressPanel"
     class="hidden mt-5 p-5 rounded-xl"
     style="
        background:rgba(124,58,237,.08);
        border:1px solid rgba(124,58,237,.25);
     ">

    <div class="flex justify-between items-center gap-3 mb-3">

        <span id="autoGradeAllProgressMessage"
              class="text-sm text-gray-300">
            Preparing grading...
        </span>

        <span id="autoGradeAllProgressPercent"
              class="font-bold text-purple-300">
            0%
        </span>

    </div>

    <div class="w-full h-3 rounded-full overflow-hidden"
         style="background:#1e293b;">

        <div id="autoGradeAllProgressBar"
             class="h-full rounded-full"
             style="
                width:0%;
                background:linear-gradient(90deg,#7c3aed,#c084fc);
                transition:width .2s ease;
             ">
        </div>

    </div>

</div>

<br>



                <div class="mt-5">

    <a
        href="{{ route('teacher.results.combined-pdf', $exam->id) }}"
        class="inline-block px-6 py-3 rounded-lg text-white font-bold"
        style="
            background: linear-gradient(135deg, #087cff, #0055c9);
            box-shadow: 0 4px 15px rgba(0, 120, 255, 0.25);
            text-decoration: none;
        "
    >
        Download Combined Result
    </a>

</div>

            </div>

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                @if($submissions->count())

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Student
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Roll
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Obtained Marks (in {{ number_format($submissions->first()->total_marks ?? 0, 0) }})
                                    </th>

                                    <!-- <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Total Marks
                                    </th> -->

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Submitted At
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Action
                                    </th>

                                    

                                </tr>
                            </thead>

                            <tbody id="examResultsTableBody" class="bg-white divide-y divide-gray-200">

                                @foreach($submissions as $submission)

                                    <tr>

                                        <td class="px-6 py-4">
                                            {{ $submission->student_name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $submission->student_roll }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold">
                                            {{ number_format($submission->obtained_marks, 2) }}
                                        </td>

                                        <!-- <td class="px-6 py-4">
                                            {{ number_format($submission->total_marks, 2) }}
                                        </td> -->

                                        <td class="px-6 py-4">
                                            {{ $submission->submitted_at }}
                                        </td>

                                      
<td class="px-6 py-4">

    <div class="flex flex-row items-center gap-3 whitespace-nowrap">

        <a
            href="{{ route('teacher.results.show', [$exam->id, $submission->id]) }}"
            class="text-blue-600 hover:text-blue-800 font-semibold"
        >
            View Details
        </a>

        <a
            href="{{ route('teacher.results.pdf', [
                'examId' => $exam->id,
                'submissionId' => $submission->id
            ]) }}"
            class="inline-block px-4 py-2 rounded-lg text-white font-semibold text-center"
            style="
                background: linear-gradient(135deg, #087cff, #0055c9);
                box-shadow: 0 4px 15px rgba(0, 120, 255, 0.25);
                text-decoration: none;
            "
        >
            Download PDF
        </a>

    </div>

</td>


                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="p-4">
                        {{ $submissions->links() }}
                    </div>

                @else

                    <div class="p-8 text-center text-gray-500">
                        No students have submitted this examination yet.
                    </div>

                @endif

            </div>

            <div class="mt-6">
                <a
                    href="{{ route('teacher.results.index') }}"
                    class="text-blue-600 hover:underline"
                >
                    ← Back to Results Dashboard
                </a>
            </div>

        </div>
    </div>


    <script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('autoGradeAllForm');

    const panel = document.getElementById('autoGradeAllProgressPanel');
    const bar = document.getElementById('autoGradeAllProgressBar');
    const percent = document.getElementById('autoGradeAllProgressPercent');
    const message = document.getElementById('autoGradeAllProgressMessage');

    if (!form) {
        return;
    }

    async function readStream(response, onEvent) {

        if (!response.ok) {
            let errorMessage = 'Auto Grade All failed.';

            try {
                const data = await response.json();
                errorMessage = data.message || errorMessage;
            } catch (e) {}

            throw new Error(errorMessage);
        }

        if (!response.body) {
            throw new Error('Your browser does not support streamed responses.');
        }

        const reader = response.body.getReader();
        const decoder = new TextDecoder();

        let buffer = '';

        while (true) {

            const { value, done } = await reader.read();

            if (done) {
                break;
            }

            buffer += decoder.decode(value, { stream: true });

            const lines = buffer.split('\n');
            buffer = lines.pop() || '';

            for (const line of lines) {

                if (!line.trim()) {
                    continue;
                }

                onEvent(JSON.parse(line));
            }
        }

        if (buffer.trim()) {
            onEvent(JSON.parse(buffer));
        }
    }

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

      

        const button = form.querySelector('button[type="submit"]');

        if (button.disabled) {
            return;
        }

        button.disabled = true;
        button.textContent = 'Marking All Students...';

        panel.classList.remove('hidden');

        bar.style.width = '0%';
        percent.textContent = '0%';
        message.textContent = 'Starting local Python model...';

        let completed = false;

        try {

            const csrfToken = form.querySelector(
                'input[name="_token"]'
            ).value;

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/x-ndjson',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            await readStream(response, function (data) {

                if (data.type === 'fallback') {

                    bar.style.width = '0%';
                    percent.textContent = '0%';
                    message.textContent = data.message;

                }

                if (data.type === 'progress') {

                    const value = Math.max(
                        0,
                        Math.min(100, data.percent || 0)
                    );

                    bar.style.width = value + '%';
                    percent.textContent = value + '%';
                    message.textContent = data.message || 'Grading...';

                }

                if (data.type === 'error') {
                    throw new Error(data.message);
                }

                if (data.type === 'complete') {

                    completed = true;

                    bar.style.width = '100%';
                    percent.textContent = '100%';

                    message.textContent =
                        data.message + ' ' +
                        data.processed_students + ' students and ' +
                        data.processed_answers + ' answers processed.';

                    // Allow the teacher to see the completed progress briefly.
                    setTimeout(function () {
                        window.location.href = data.redirect_url;
                    }, 1200);
                }

            });

            if (!completed) {
                throw new Error('The grading process ended without a final result.');
            }

        } catch (error) {

            message.textContent = error.message;
            message.style.color = '#f87171';

            button.disabled = false;
            button.textContent = 'Auto Grade All';

        }

    });

});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('autoGradeAllForm');
    const panel = document.getElementById('autoGradeAllProgressPanel');
    const bar = document.getElementById('autoGradeAllProgressBar');
    const percent = document.getElementById('autoGradeAllProgressPercent');
    const message = document.getElementById('autoGradeAllProgressMessage');

    if (!form || !panel || !bar || !percent || !message) return;

    const button = form.querySelector('button[type="submit"]');

    async function refreshResultsTable() {
        try {
            const response = await fetch(window.location.href, {
                method: 'GET',
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                cache: 'no-store'
            });

            if (!response.ok) return false;

            const html = await response.text();
            const parser = new DOMParser();
            const latestPage = parser.parseFromString(html, 'text/html');

            const latestBody = latestPage.querySelector('#examResultsTableBody');
            const currentBody = document.getElementById('examResultsTableBody');

            if (!latestBody || !currentBody) return false;

            currentBody.innerHTML = latestBody.innerHTML;

            return true;

        } catch (error) {
            console.error('Could not refresh examination results:', error);
            return false;
        }
    }

    async function readStream(response, onEvent) {

        if (!response.ok) {
            let errorMessage = 'Auto Grade All failed.';

            try {
                const data = await response.json();
                errorMessage = data.message || errorMessage;
            } catch (e) {}

            throw new Error(errorMessage);
        }

        if (!response.body) {
            throw new Error('Your browser does not support streamed responses.');
        }

        const reader = response.body.getReader();
        const decoder = new TextDecoder();
        let buffer = '';

        while (true) {
            const { value, done } = await reader.read();

            if (done) break;

            buffer += decoder.decode(value, { stream: true });

            const lines = buffer.split('\n');
            buffer = lines.pop() || '';

            for (const line of lines) {
                if (line.trim()) {
                    await onEvent(JSON.parse(line));
                }
            }
        }

        if (buffer.trim()) {
            await onEvent(JSON.parse(buffer));
        }
    }

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (button.disabled) return;

        button.disabled = true;
        button.textContent = 'Grading All Students...';

        panel.classList.remove('hidden');

        bar.style.width = '0%';
        percent.textContent = '0%';
        message.textContent = 'Starting local Python model...';
        message.style.color = '';

        let completed = false;

        try {
            const csrfToken = form.querySelector(
                'input[name="_token"]'
            ).value;

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/x-ndjson',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            await readStream(response, async function (data) {

                if (data.type === 'fallback') {
                    bar.style.width = '0%';
                    percent.textContent = '0%';
                    message.textContent = data.message;
                }

                if (data.type === 'progress') {
                    const value = Math.max(
                        0,
                        Math.min(100, Number(data.percent) || 0)
                    );

                    bar.style.width = value + '%';
                    percent.textContent = Math.round(value) + '%';
                    message.textContent = data.message || 'Grading...';
                }

                if (data.type === 'error') {
                    throw new Error(data.message);
                }

                if (data.type === 'complete') {

                    completed = true;

                    bar.style.width = '100%';
                    percent.textContent = '100%';

                    message.textContent =
                        'Grading completed. Updating the results table...';

                    const refreshed = await refreshResultsTable();

                    if (refreshed) {
                        message.textContent =
                            (data.message || 'Grading completed.') +
                            ' ' +
                            data.processed_students +
                            ' students and ' +
                            data.processed_answers +
                            ' answers processed. Results updated without reloading.';
                    } else {
                        message.textContent =
                            'Grading completed successfully, but the table could not be refreshed. Please refresh the page manually.';
                    }

                    message.style.color = '#16a34a';
                }
            });

            if (!completed) {
                throw new Error(
                    'The grading process ended without a final result.'
                );
            }

        } catch (error) {

            message.textContent = error.message;
            message.style.color = '#f87171';

        } finally {

            button.disabled = false;
            button.textContent = 'Auto Mark All';

        }

    });

});
</script>


</x-app2-layout>
