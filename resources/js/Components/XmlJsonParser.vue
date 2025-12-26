<template>
    <div class="max-w-7xl mx-auto">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">XML/JSON Parser & Formatter</h2>
            <p class="text-gray-600">Načtěte a zformátujte XML nebo JSON data z URL s možností toggle jednotlivých elementů</p>
        </div>

        <!-- URL Input -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
            <div class="flex gap-4">
                <div class="flex-1">
                    <input
                        type="url"
                        v-model="url"
                        placeholder="Zadejte URL adresu (např. https://api.example.com/data.json)"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-colors"
                        @keyup.enter="fetchData"
                    />
                </div>
                <button
                    @click="fetchData"
                    :disabled="loading || !url"
                    class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ loading ? 'Načítám...' : 'Načíst' }}
                </button>
            </div>
            <div v-if="error" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
                {{ error }}
            </div>
        </div>

        <!-- Split View -->
        <div v-if="data" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Source Panel -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Zdroj</h3>
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full uppercase">
                        {{ detectedType }}
                    </span>
                </div>
                <div class="p-6">
                    <pre class="bg-gray-50 p-4 rounded-lg overflow-auto max-h-[600px] text-sm font-mono text-gray-800 whitespace-pre-wrap break-words">{{ rawData }}</pre>
                </div>
            </div>

            <!-- Formatted Panel -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Formátování</h3>
                    <div class="flex gap-2">
                        <button
                            @click="expandAll"
                            class="px-3 py-1 text-sm bg-gray-200 hover:bg-gray-300 rounded-lg transition-colors"
                        >
                            Rozbalit vše
                        </button>
                        <button
                            @click="collapseAll"
                            class="px-3 py-1 text-sm bg-gray-200 hover:bg-gray-300 rounded-lg transition-colors"
                        >
                            Sbalit vše
                        </button>
                        <button
                            @click="copyFormatted"
                            class="px-3 py-1 text-sm bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg transition-colors"
                        >
                            Kopírovat
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <div class="overflow-auto max-h-[600px]">
                        <JsonViewer
                            v-if="detectedType === 'json'"
                            :data="parsedData"
                            :expanded-nodes="expandedNodes"
                            @toggle="toggleNode"
                        />
                        <XmlViewer
                            v-else-if="detectedType === 'xml'"
                            :data="parsedData"
                            :expanded-nodes="expandedNodes"
                            @toggle="toggleNode"
                        />
                        <div v-else class="text-gray-500 text-center py-8">
                            Formátování není dostupné pro tento typ dat
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="bg-white rounded-2xl shadow-xl p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Zadejte URL adresu</h3>
            <p class="text-gray-600">Načtěte XML nebo JSON data z libovolné URL adresy pro jejich zformátování a prohlížení</p>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import JsonViewer from './XmlJsonParser/JsonViewer.vue';
import XmlViewer from './XmlJsonParser/XmlViewer.vue';
import axios from 'axios';
import { useRoute } from '@/composables/useRoute';

const route = useRoute();

const url = ref('');
const loading = ref(false);
const error = ref('');
const rawData = ref('');
const parsedData = ref(null);
const detectedType = ref('');
const expandedNodes = ref(new Set());
const copied = ref(false);

const data = computed(() => parsedData.value !== null);

const fetchData = async () => {
    if (!url.value) return;

    loading.value = true;
    error.value = '';
    parsedData.value = null;
    rawData.value = '';
    expandedNodes.value.clear();

    try {
        const response = await axios.post(route('api.fetch-data'), {
            url: url.value,
        });

        if (response.data.success) {
            rawData.value = response.data.data;
            detectedType.value = response.data.type;

            // Parse data based on type
            if (response.data.type === 'json') {
                try {
                    const parsed = JSON.parse(response.data.data);
                    parsedData.value = parsed;
                    // Auto-expand root
                    expandedNodes.value.add('root');
                } catch (e) {
                    error.value = 'Chyba při parsování JSON: ' + e.message;
                }
            } else if (response.data.type === 'xml') {
                try {
                    const parser = new DOMParser();
                    const xmlDoc = parser.parseFromString(response.data.data, 'text/xml');
                    
                    // Check for parsing errors
                    const parseError = xmlDoc.querySelector('parsererror');
                    if (parseError) {
                        error.value = 'Chyba při parsování XML: ' + parseError.textContent;
                        return;
                    }
                    
                    // Convert XML root element to JSON object with root element name as key
                    const rootElementName = xmlDoc.documentElement.nodeName;
                    const rootData = xmlToJson(xmlDoc.documentElement);
                    parsedData.value = { [rootElementName]: rootData };
                    // Auto-expand root
                    expandedNodes.value.add('root');
                } catch (e) {
                    error.value = 'Chyba při parsování XML: ' + e.message;
                }
            } else {
                error.value = 'Nepodporovaný formát dat. Podporujeme pouze JSON a XML.';
            }
        } else {
            error.value = response.data.error || 'Chyba při načítání dat';
        }
    } catch (e) {
        error.value = e.response?.data?.error || e.message || 'Chyba při načítání dat';
    } finally {
        loading.value = false;
    }
};

const xmlToJson = (xml) => {
    // Text node - return as object with @text property for consistency
    if (xml.nodeType === 3) {
        const text = xml.nodeValue.trim();
        return text ? { '@text': text } : {};
    }

    // Comment node or other - return empty object
    if (xml.nodeType !== 1) {
        return {};
    }

    // Element node - always return an object
    const result = {};

    // Process attributes
    if (xml.attributes && xml.attributes.length > 0) {
        result['@attributes'] = {};
        for (let j = 0; j < xml.attributes.length; j++) {
            const attribute = xml.attributes.item(j);
            result['@attributes'][attribute.nodeName] = attribute.nodeValue;
        }
    }

    // Process child nodes
    if (xml.hasChildNodes()) {
        const textParts = [];
        const childElements = {};

        for (let i = 0; i < xml.childNodes.length; i++) {
            const child = xml.childNodes.item(i);
            
            // Text node
            if (child.nodeType === 3) {
                const text = child.nodeValue.trim();
                if (text) {
                    textParts.push(text);
                }
            }
            // Element node
            else if (child.nodeType === 1) {
                const childName = child.nodeName;
                const childValue = xmlToJson(child);
                
                // Skip empty objects
                if (typeof childValue === 'object' && Object.keys(childValue).length === 0) {
                    continue;
                }

                if (childElements[childName] === undefined) {
                    childElements[childName] = childValue;
                } else {
                    // Convert to array if multiple elements with same name
                    if (!Array.isArray(childElements[childName])) {
                        childElements[childName] = [childElements[childName]];
                    }
                    childElements[childName].push(childValue);
                }
            }
        }

        // Combine text parts
        const textContent = textParts.length > 0 ? textParts.join(' ').trim() : '';

        // Add child elements to result
        if (Object.keys(childElements).length > 0) {
            Object.assign(result, childElements);
        }
        
        // Add text content if present
        if (textContent) {
            result['@text'] = textContent;
        }
    }

    return result;
};

const toggleNode = (path) => {
    const newSet = new Set(expandedNodes.value);
    if (newSet.has(path)) {
        newSet.delete(path);
    } else {
        newSet.add(path);
    }
    expandedNodes.value = newSet;
};

const expandAll = () => {
    const newExpanded = new Set(['root']);
    traverseAndExpand(parsedData.value, 'root', newExpanded);
    expandedNodes.value = newExpanded;
};

const traverseAndExpand = (obj, path, expanded) => {
    if (typeof obj === 'object' && obj !== null) {
        expanded.add(path);
        if (Array.isArray(obj)) {
            obj.forEach((item, index) => {
                const newPath = path + '[' + index + ']';
                traverseAndExpand(item, newPath, expanded);
            });
        } else {
            Object.keys(obj).forEach(key => {
                if (key !== '@attributes') {
                    const newPath = path + '.' + key;
                    traverseAndExpand(obj[key], newPath, expanded);
                }
            });
        }
    }
};

const collapseAll = () => {
    expandedNodes.value.clear();
};

const copyFormatted = async () => {
    try {
        const formatted = detectedType.value === 'json'
            ? JSON.stringify(parsedData.value, null, 2)
            : rawData.value;
        await navigator.clipboard.writeText(formatted);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch (e) {
        console.error('Chyba při kopírování:', e);
    }
};
</script>

