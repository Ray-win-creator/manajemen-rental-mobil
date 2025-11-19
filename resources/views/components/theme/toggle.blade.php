<div x-data="{ darkMode: $persist(false).as('darkMode') }" x-init="
    $watch('darkMode', val => {
        if (val) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    });
    
    if (darkMode) {
        document.documentElement.classList.add('dark');
    }
" class="relative inline-block">
    <button 
        @click="darkMode = !darkMode"
        class="p-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors duration-300"
        :class="{ 'bg-gray-300 dark:bg-gray-600': darkMode }"
    >
        <i x-show="!darkMode" class="fas fa-sun"></i>
        <i x-show="darkMode" class="fas fa-moon"></i>
    </button>
</div>