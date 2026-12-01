<link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.dataTables.min.css">
<style>
    .dt-container .dt-layout-row {
        align-items: center;
        gap: 1rem;
    }
    .dt-container .dt-search input,
    .dt-container .dt-length select {
        padding: 0.5rem 0.75rem;
        font-size: 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.75rem;
        color: #334155;
    }
    .dt-container .dt-search input:focus,
    .dt-container .dt-length select:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
    }
    .dt-container .dt-info,
    .dt-container .dt-length,
    .dt-container .dt-search {
        font-size: 0.75rem;
        color: #64748b;
    }
    .dt-container table.dataTable {
        width: 100% !important;
        border-collapse: collapse;
    }
    .dt-container table.dataTable thead th {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 1rem 1.5rem;
        text-align: left;
    }
    .dt-container table.dataTable tbody td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dt-container table.dataTable tbody tr:hover {
        background-color: rgba(248, 250, 252, 0.8);
    }
    .dt-container .dt-paging .dt-paging-button {
        border-radius: 0.6rem;
        padding: 0.35rem 0.7rem;
        font-size: 0.75rem;
        color: #475569 !important;
        border: 1px solid transparent;
    }
    .dt-container .dt-paging .dt-paging-button.current {
        background: #4338ca !important;
        color: #fff !important;
    }
    .dt-container .dt-paging .dt-paging-button:hover:not(.disabled) {
        background: #eef2ff !important;
        color: #3730a3 !important;
    }
    .dt-container .dt-paging .dt-paging-button.disabled {
        color: #cbd5e1 !important;
    }
    .dt-container .dt-processing {
        font-size: 0.75rem;
        color: #64748b;
    }
</style>
