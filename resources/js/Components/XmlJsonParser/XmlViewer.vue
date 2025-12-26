<template>
    <div class="xml-viewer">
        <XmlNode
            :data="data"
            :path="'root'"
            :expanded-nodes="expandedNodes"
            @toggle="$emit('toggle', $event)"
        />
    </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';
import XmlNode from './XmlNode.vue';

defineProps({
    data: {
        type: Object,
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
.xml-viewer {
    font-family: 'Courier New', monospace;
    font-size: 14px;
    line-height: 1.6;
}
</style>

