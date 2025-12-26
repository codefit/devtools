<template>
    <footer class="bg-slate-900 text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">O projektu</h3>
                    <p class="text-slate-400 text-sm">
                        Kolekce užitečných nástrojů a utilit pro vývojáře. 
                        Všechny nástroje jsou zdarma a open source.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Nástroje</h3>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li>
                            <Link :href="route('tools.password-generator')" class="hover:text-white transition-colors">
                                Generátor hesel
                            </Link>
                        </li>
                        <li>
                            <Link :href="route('tools.xml-json-parser')" class="hover:text-white transition-colors">
                                XML/JSON Parser
                            </Link>
                        </li>
                        <li class="text-slate-500">Další nástroje připravujeme...</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontakt</h3>
                    <p class="text-slate-400 text-sm">
                        Máte nápad na nový nástroj? Dejte nám vědět!
                    </p>
                </div>
            </div>
            <div class="border-t border-slate-800 mt-8 pt-8 text-center text-sm text-slate-400">
                <p>&copy; {{ new Date().getFullYear() }} DevTools. Všechna práva vyhrazena.</p>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const route = useRoute();
</script>

