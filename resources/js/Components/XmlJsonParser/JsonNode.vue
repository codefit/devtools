<template>
    <div class="json-node">
        <!-- Object/Array -->
        <div v-if="isObjectOrArray">
            <div class="flex items-center gap-2 mb-1">
                <button
                    @click="toggle"
                    class="text-gray-600 hover:text-blue-600 transition-colors"
                >
                    <svg
                        v-if="isExpanded"
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                    <svg
                        v-else
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                <span class="font-semibold text-gray-700">
                    {{ label }}
                    <span class="text-gray-500 text-xs ml-2">({{ itemCount }})</span>
                </span>
            </div>
            <div v-if="isExpanded" class="ml-6 border-l-2 border-gray-200 pl-4 space-y-1">
                <JsonNode
                    v-for="item in items"
                    :key="item.key"
                    :data="item.value"
                    :path="getPath(item.key)"
                    :key-name="String(item.key)"
                    :expanded-nodes="expandedNodes"
                    @toggle="$emit('toggle', $event)"
                />
            </div>
        </div>

        <!-- Primitive value -->
        <div v-else class="flex items-start gap-2">
            <span v-if="keyName" class="text-blue-600 font-semibold">{{ keyName }}:</span>
            <span :class="valueClass">{{ formattedValue }}</span>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
    data: {
        type: [Object, Array, String, Number, Boolean, null],
        required: true,
    },
    path: {
        type: String,
        required: true,
    },
    keyName: {
        type: String,
        default: null,
    },
    expandedNodes: {
        type: Set,
        default: () => new Set(),
    },
});

const emit = defineEmits(['toggle']);

const isObjectOrArray = computed(() => {
    return typeof props.data === 'object' && props.data !== null;
});

const isArray = computed(() => Array.isArray(props.data));

const label = computed(() => {
    if (isArray.value) {
        return 'Array';
    }
    return 'Object';
});

const items = computed(() => {
    if (isArray.value) {
        return props.data.map((item, index) => ({ key: index, value: item }));
    }
    return Object.entries(props.data).map(([key, value]) => ({ key, value }));
});

const itemCount = computed(() => {
    if (isArray.value) {
        return props.data.length;
    }
    return Object.keys(props.data).length;
});

const isExpanded = computed(() => {
    return props.expandedNodes.has(props.path);
});

const getPath = (key) => {
    if (isArray.value) {
        return props.path + '[' + key + ']';
    }
    return props.path + '.' + key;
};

const toggle = () => {
    emit('toggle', props.path);
};

const formattedValue = computed(() => {
    if (props.data === null) return 'null';
    if (typeof props.data === 'string') return `"${props.data}"`;
    return String(props.data);
});

const valueClass = computed(() => {
    if (props.data === null) return 'text-gray-500';
    if (typeof props.data === 'number') return 'text-purple-600';
    if (typeof props.data === 'boolean') return 'text-orange-600';
    return 'text-green-600';
});
</script>

<style scoped>
.json-node {
    line-height: 1.8;
}
</style>

