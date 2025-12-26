<template>
    <div class="xml-node">
        <!-- Display @attributes if present -->
        <div v-if="data['@attributes']" class="mb-2 text-xs text-gray-500 italic">
            <div v-for="(attrValue, attrName) in data['@attributes']" :key="attrName" class="ml-4">
                @{{ attrName }}="{{ attrValue }}"
            </div>
        </div>
        
        <!-- Display @text if present and no child elements -->
        <div v-if="data['@text'] && !hasChildElements(data)" class="text-green-600 ml-4 mt-2">
            {{ formatValue(data['@text']) }}
        </div>

        <!-- Iterate over all keys except @attributes and @text -->
        <template v-for="(value, key) in data" :key="key">
            <div v-if="key !== '@attributes' && key !== '@text'" class="mb-2">
                <div class="flex items-center gap-2 mb-1">
                    <button
                        v-if="isObject(value)"
                        @click="toggle(getPath(key))"
                        class="text-gray-600 hover:text-blue-600 transition-colors"
                    >
                        <svg
                            v-if="isExpanded(getPath(key))"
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
                    <span class="text-red-600 font-semibold">
                        &lt;{{ key }}&gt;
                        <span v-if="isArray(value) && isExpanded(getPath(key))" class="text-gray-500 text-xs ml-2">
                            ({{ value.length }})
                        </span>
                    </span>
                </div>
                
                <!-- Expanded object - show all nested elements -->
                <div v-if="isExpanded(getPath(key)) && isObject(value)" class="ml-6 border-l-2 border-gray-200 pl-4">
                    <!-- Single object - recursively render XmlNode -->
                    <XmlNode
                        v-if="!isArray(value)"
                        :data="value"
                        :path="getPath(key)"
                        :expanded-nodes="expandedNodes"
                        @toggle="$emit('toggle', $event)"
                    />
                    <!-- Array of objects -->
                    <template v-else>
                        <div v-for="(item, index) in value" :key="index" class="mb-2">
                            <div class="text-gray-500 text-xs mb-1">[{{ index }}]</div>
                            <XmlNode
                                v-if="isObject(item)"
                                :data="item"
                                :path="getArrayPath(key, index)"
                                :expanded-nodes="expandedNodes"
                                @toggle="$emit('toggle', $event)"
                            />
                            <div v-else class="text-green-600 ml-4">
                                {{ formatValue(item) }}
                            </div>
                        </div>
                    </template>
                </div>
                
                <!-- Collapsed object -->
                <div v-else-if="isObject(value) && !isExpanded(getPath(key))" class="ml-4">
                    <div v-if="value['@text']" class="text-green-600">
                        {{ formatValue(value['@text']) }}
                    </div>
                    <div v-else class="text-gray-400 text-sm italic">
                        (objekt - klikněte pro rozbalení)
                    </div>
                </div>
                
                <!-- Primitive value (string, number, etc.) -->
                <div v-else-if="!isObject(value) && !isArray(value)" class="text-green-600 ml-4">
                    {{ formatValue(value) }}
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    path: {
        type: String,
        required: true,
    },
    expandedNodes: {
        type: Set,
        default: () => new Set(),
    },
});

const emit = defineEmits(['toggle']);

const isObject = (value) => {
    return typeof value === 'object' && value !== null && !Array.isArray(value);
};

const isArray = (value) => {
    return Array.isArray(value);
};

const isExpanded = (path) => {
    return props.expandedNodes.has(path);
};

const getPath = (key) => {
    return props.path + '.' + key;
};

const getArrayPath = (key, index) => {
    return props.path + '.' + key + '[' + index + ']';
};

const toggle = (path) => {
    emit('toggle', path);
};

const formatValue = (value) => {
    if (value === null) return 'null';
    if (typeof value === 'string') return `"${value}"`;
    return String(value);
};

const hasChildElements = (obj) => {
    if (!obj || typeof obj !== 'object') return false;
    const keys = Object.keys(obj);
    // Check if there are any keys other than @attributes and @text
    return keys.some(key => key !== '@attributes' && key !== '@text');
};
</script>

<style scoped>
.xml-node {
    line-height: 1.8;
}
</style>
