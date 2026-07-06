<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Lista individual de ferramentas</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            color: #111827;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 28px;
        }

        h1 {
            font-size: 20px;
            margin: 0 0 4px;
        }

        h2 {
            font-size: 14px;
            margin: 0 0 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            font-size: 10px;
            text-transform: uppercase;
        }

        .header {
            border-bottom: 2px solid #111827;
            margin-bottom: 18px;
            padding-bottom: 12px;
        }

        .muted {
            color: #4b5563;
        }

        .code {
            border: 2px solid #111827;
            display: inline-block;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 4px;
            padding: 8px 14px;
        }

        .grid {
            display: table;
            margin-bottom: 18px;
            width: 100%;
        }

        .grid-row {
            display: table-row;
        }

        .grid-cell {
            border: 1px solid #d1d5db;
            display: table-cell;
            padding: 8px;
            width: 25%;
        }

        .label {
            color: #4b5563;
            display: block;
            font-size: 10px;
            text-transform: uppercase;
        }

        .value {
            display: block;
            font-size: 12px;
            margin-top: 3px;
        }

        .section {
            margin-top: 18px;
        }

        .signature-grid {
            display: table;
            margin-top: 52px;
            width: 100%;
        }

        .signature-cell {
            display: table-cell;
            padding: 0 20px;
            text-align: center;
            width: 50%;
        }

        .signature-line {
            border-top: 1px solid #111827;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lista individual de ferramentas</h1>
        <div class="muted">Documento de controle operacional para conferencia na fabrica.</div>
    </div>

    <div class="grid">
        <div class="grid-row">
            <div class="grid-cell">
                <span class="label">Manutentor</span>
                <span class="value">{{ $list->employeeProfile->user->name }}</span>
            </div>
            <div class="grid-cell">
                <span class="label">Cargo</span>
                <span class="value">{{ $list->employeeProfile->position->name }}</span>
            </div>
            <div class="grid-cell">
                <span class="label">Status da lista</span>
                <span class="value">{{ $list->status }}</span>
            </div>
            <div class="grid-cell">
                <span class="label">Data de emissao</span>
                <span class="value">{{ $issuedAt->format('d/m/Y H:i') }}</span>
            </div>
        </div>
        <div class="grid-row">
            <div class="grid-cell">
                <span class="label">Ultima revisao</span>
                <span class="value">{{ $list->last_reviewed_at?->format('d/m/Y H:i') ?? '-' }}</span>
            </div>
            <div class="grid-cell">
                <span class="label">Prazo de revisao</span>
                <span class="value">{{ $list->review_due_at?->format('d/m/Y') ?? '-' }}</span>
            </div>
            <div class="grid-cell" colspan="2">
                <span class="label">Codigo das ferramentas do manutentor</span>
                <span class="code">{{ $list->employeeProfile->tool_code }}</span>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Ferramentas sob responsabilidade</h2>

        <table>
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Ferramenta</th>
                    <th>Quantidade</th>
                    <th>Condicao</th>
                    <th>Observacoes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($list->items as $item)
                    <tr>
                        <td>{{ $item->toolType->category->name }}</td>
                        <td>{{ $item->toolType->name }}</td>
                        <td>{{ $item->quantity }} {{ $item->toolType->unit }}</td>
                        <td>{{ $item->condition }}</td>
                        <td>{{ $item->notes ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Nenhuma ferramenta cadastrada nesta lista.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($list->notes)
        <div class="section">
            <h2>Observacoes da lista</h2>
            <div>{{ $list->notes }}</div>
        </div>
    @endif

    <div class="signature-grid">
        <div class="signature-cell">
            <div class="signature-line">Assinatura do manutentor</div>
        </div>
        <div class="signature-cell">
            <div class="signature-line">Assinatura do gestor</div>
        </div>
    </div>
</body>
</html>
