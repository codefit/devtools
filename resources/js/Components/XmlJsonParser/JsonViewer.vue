<template>
    <div class="json-viewer">
        <JsonNode
            :data="data"
            :path="'root'"
            :expanded-nodes="expandedNodes"
            @toggle="$emit('toggle', $event)"
        />
    </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';
import JsonNode from './JsonNode.vue';

defineProps({
    data: {
        type: [Object, Array, String, Number, Boolean, null],
        required: true,
    },
    expandedNodes: {
        type: Set,
        default: () => new Set(),
    },
});

defineEmits(['toggle']);
</script>

<style scoped>
.json-viewer {
    font-family: 'Courier New', monospace;
    font-size: 14px;
    line-height: 1.6;
}
</style>

