<template>
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Generátor hesel</h2>
                <p class="text-gray-600">Vytvořte si silné a bezpečné heslo na míru</p>
            </div>

            <!-- Password Display -->
            <div class="mb-8">
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex-1 relative">
                        <input
                            type="text"
                            :value="password"
                            readonly
                            class="w-full px-6 py-4 text-lg font-mono bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-colors"
                        />
                        <div class="absolute right-4 top-1/2 -translate-y-1/2">
                            <button
                                @click="regeneratePassword"
                                class="p-2 text-gray-400 hover:text-blue-600 transition-colors"
                                title="Obnovit heslo"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <button
                        @click="copyPassword"
                        class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                    >
                        {{ copied ? 'Zkopírováno!' : 'Kopírovat' }}
                    </button>
                </div>
                
                <!-- Strength Indicator -->
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-gray-700">Síla hesla:</span>
                    <div class="flex-1 h-3 bg-gray-200 rounded-full overflow-hidden">
                        <div
                            class="h-full transition-all duration-300 rounded-full"
                            :class="strengthColor"
                            :style="{ width: strengthPercentage + '%' }"
                        ></div>
                    </div>
                    <span
                        class="px-3 py-1 rounded-full text-sm font-semibold"
                        :class="strengthBadgeClass"
                    >
                        {{ strengthLabel }}
                    </span>
                </div>
            </div>

            <!-- Length Control -->
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-700 mb-4">
                    Délka hesla: <span class="text-blue-600 text-lg">{{ length }}</span>
                </label>
                <div class="flex items-center gap-4">
                    <button
                        @click="decreaseLength"
                        :disabled="length <= 4"
                        class="w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center justify-center"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                        </svg>
                    </button>
                    <input
                        type="range"
                        v-model.number="length"
                        min="4"
                        max="64"
                        class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer slider"
                    />
                    <button
                        @click="increaseLength"
                        :disabled="length >= 64"
                        class="w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center justify-center"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Character Options -->
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-700 mb-4">
                    Použité znaky:
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <label class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:border-blue-300"
                           :class="uppercase ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                        <input
                            type="checkbox"
                            v-model="uppercase"
                            class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 focus:ring-2"
                        />
                        <span class="ml-3 font-medium text-gray-700">ABC (Velká)</span>
                    </label>
                    
                    <label class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:border-blue-300"
                           :class="lowercase ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                        <input
                            type="checkbox"
                            v-model="lowercase"
                            class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 focus:ring-2"
                        />
                        <span class="ml-3 font-medium text-gray-700">abc (Malá)</span>
                    </label>
                    
                    <label class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:border-blue-300"
                           :class="numbers ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                        <input
                            type="checkbox"
                            v-model="numbers"
                            class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 focus:ring-2"
                        />
                        <span class="ml-3 font-medium text-gray-700">123 (Čísla)</span>
                    </label>
                    
                    <label class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all hover:border-blue-300"
                           :class="symbols ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                        <input
                            type="checkbox"
                            v-model="symbols"
                            class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 focus:ring-2"
                        />
                        <span class="ml-3 font-medium text-gray-700">#$& (Symboly)</span>
                    </label>
                </div>
            </div>

            <!-- Additional Options -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <label class="flex items-center cursor-pointer">
                    <input
                        type="checkbox"
                        v-model="excludeSimilar"
                        class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500 focus:ring-2"
                    />
                    <span class="ml-3 text-sm text-gray-700">Vyloučit podobné znaky (0, O, I, l)</span>
                </label>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const password = ref('');
const length = ref(16);
const uppercase = ref(true);
const lowercase = ref(true);
const numbers = ref(true);
const symbols = ref(false);
const excludeSimilar = ref(false);
const copied = ref(false);

const uppercaseChars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
const lowercaseChars = 'abcdefghijklmnopqrstuvwxyz';
const numberChars = '0123456789';
const symbolChars = '!@#$%^&*()_+-=[]{}|;:,.<>?';
const similarChars = '0OIl1';

const availableChars = computed(() => {
    let chars = '';
    if (uppercase.value) chars += uppercaseChars;
    if (lowercase.value) chars += lowercaseChars;
    if (numbers.value) chars += numberChars;
    if (symbols.value) chars += symbolChars;
    
    if (excludeSimilar.value && chars) {
        chars = chars.split('').filter(char => !similarChars.includes(char)).join('');
    }
    
    return chars;
});

const generatePassword = () => {
    const chars = availableChars.value;
    
    if (!chars) {
        password.value = 'Vyberte alespoň jeden typ znaků';
        return;
    }
    
    // Generate password using available characters (can repeat characters)
    let result = '';
    const array = new Uint8Array(length.value);
    crypto.getRandomValues(array);
    
    for (let i = 0; i < length.value; i++) {
        result += chars[array[i] % chars.length];
    }
    
    password.value = result;
};

const copyPassword = async () => {
    if (!password.value) return;
    
    try {
        await navigator.clipboard.writeText(password.value);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch (err) {
        console.error('Chyba při kopírování:', err);
    }
};

const regeneratePassword = () => {
    generatePassword();
};

const increaseLength = () => {
    if (length.value < 64) length.value++;
};

const decreaseLength = () => {
    if (length.value > 4) length.value--;
};

const calculateStrength = computed(() => {
    if (!password.value || password.value.length === 0) return { score: 0, label: 'Žádné' };
    
    let score = 0;
    
    // Length score
    if (password.value.length >= 8) score += 1;
    if (password.value.length >= 12) score += 1;
    if (password.value.length >= 16) score += 1;
    if (password.value.length >= 20) score += 1;
    
    // Character variety
    if (uppercase.value && /[A-Z]/.test(password.value)) score += 1;
    if (lowercase.value && /[a-z]/.test(password.value)) score += 1;
    if (numbers.value && /[0-9]/.test(password.value)) score += 1;
    if (symbols.value && /[^A-Za-z0-9]/.test(password.value)) score += 1;
    
    return {
        score: Math.min(score, 8),
        label: score <= 2 ? 'Velmi slabé' : 
               score <= 4 ? 'Slabé' : 
               score <= 6 ? 'Střední' : 
               score <= 7 ? 'Silné' : 'Velmi silné'
    };
});

const strengthPercentage = computed(() => {
    return (calculateStrength.value.score / 8) * 100;
});

const strengthLabel = computed(() => calculateStrength.value.label);

const strengthColor = computed(() => {
    const score = calculateStrength.value.score;
    if (score <= 2) return 'bg-red-500';
    if (score <= 4) return 'bg-orange-500';
    if (score <= 6) return 'bg-yellow-500';
    if (score <= 7) return 'bg-green-500';
    return 'bg-green-600';
});

const strengthBadgeClass = computed(() => {
    const score = calculateStrength.value.score;
    if (score <= 2) return 'bg-red-100 text-red-800';
    if (score <= 4) return 'bg-orange-100 text-orange-800';
    if (score <= 6) return 'bg-yellow-100 text-yellow-800';
    if (score <= 7) return 'bg-green-100 text-green-800';
    return 'bg-green-100 text-green-800';
});

watch([length, uppercase, lowercase, numbers, symbols, excludeSimilar], () => {
    generatePassword();
}, { immediate: false });

onMounted(() => {
    generatePassword();
});
</script>

<style scoped>
.slider::-webkit-slider-thumb {
    appearance: none;
    width: 20px;
    height: 20px;
    background: #3b82f6;
    border-radius: 50%;
    cursor: pointer;
}

.slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    background: #3b82f6;
    border-radius: 50%;
    cursor: pointer;
    border: none;
}
</style>

