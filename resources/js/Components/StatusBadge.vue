<script setup>
import { computed } from 'vue';

const props = defineProps({
    value: {
        type: [String, Number, Boolean],
        default: null,
    },
    kind: {
        type: String,
        default: 'status',
    },
});

const labelMaps = {
    status: {
        active: 'Ativo',
        inactive: 'Inativo',
        pending: 'Pendente',
        approved: 'Aprovada',
        rejected: 'Recusada',
        cancelled: 'Cancelada',
        pending_initial_setup: 'Configuração inicial',
        updated: 'Atualizada',
        outdated: 'Desatualizada',
        under_review: 'Em revisão',
        pending_confirmation: 'Aguardando confirmação',
        confirmed: 'Confirmada',
        refused: 'Recusada',
        open: 'Aberta',
        in_review: 'Em análise',
        resolved: 'Resolvida',
    },
    reason: {
        new_tool: 'Nova ferramenta',
        replacement: 'Reposição',
        damaged_tool: 'Ferramenta avariada',
        lost_tool: 'Ferramenta perdida',
        list_update: 'Atualização de lista',
        other: 'Outro',
    },
    condition: {
        good: 'Boa',
        worn: 'Desgastada',
        damaged: 'Avariada',
        missing: 'Ausente',
    },
    incidentType: {
        damaged: 'Avaria',
        lost: 'Perda',
        worn: 'Desgaste',
        missing: 'Ausente',
        replacement_needed: 'Reposição necessária',
        list_update: 'Atualização de lista',
        other: 'Outro',
    },
};

const toneMaps = {
    green: [
        'active',
        'approved',
        'updated',
        'confirmed',
        'resolved',
        'good',
    ],
    amber: [
        'pending',
        'pending_initial_setup',
        'pending_confirmation',
        'under_review',
        'in_review',
        'worn',
        'replacement',
        'replacement_needed',
        'list_update',
    ],
    red: [
        'rejected',
        'refused',
        'outdated',
        'damaged',
        'damaged_tool',
        'lost',
        'lost_tool',
        'missing',
    ],
    gray: ['cancelled', 'inactive', 'other'],
};

const toneClasses = {
    green: 'bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-900/40 dark:text-emerald-200 dark:ring-emerald-400/20',
    amber: 'bg-amber-100 text-amber-800 ring-amber-600/20 dark:bg-amber-900/40 dark:text-amber-200 dark:ring-amber-400/20',
    red: 'bg-rose-100 text-rose-800 ring-rose-600/20 dark:bg-rose-900/40 dark:text-rose-200 dark:ring-rose-400/20',
    gray: 'bg-gray-100 text-gray-700 ring-gray-500/20 dark:bg-gray-700 dark:text-gray-200 dark:ring-gray-400/20',
};

const normalizedValue = computed(() => {
    if (props.value === true) {
        return 'active';
    }

    if (props.value === false) {
        return 'inactive';
    }

    return String(props.value ?? '').trim().toLowerCase();
});

const label = computed(() => {
    const map = labelMaps[props.kind] ?? labelMaps.status;
    const value = normalizedValue.value;

    if (map[value]) {
        return map[value];
    }

    return value
        ? value
              .replace(/[-_]+/g, ' ')
              .replace(/\b\w/g, (letter) => letter.toUpperCase())
        : '-';
});

const tone = computed(() => {
    const value = normalizedValue.value;

    return (
        Object.entries(toneMaps).find(([, values]) =>
            values.includes(value),
        )?.[0] ?? 'gray'
    );
});

const classes = computed(() => toneClasses[tone.value]);
</script>

<template>
    <span
        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset"
        :class="classes"
    >
        {{ label }}
    </span>
</template>
