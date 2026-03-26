<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
<div class="layout-container flex h-full grow flex-col">
<div class="px-4 md:px-10 lg:px-40 flex flex-1 justify-center py-5">
<div class="layout-content-container flex flex-col max-w-[1200px] flex-1">
<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-slate-200 dark:border-slate-800 px-4 md:px-10 py-4">
    <div class="flex items-center gap-4 text-slate-900 dark:text-slate-100">
        <div class="size-6 text-primary">
            <span class="material-symbols-outlined">map</span>
        </div>
        <h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">
            <a href="/">MapMange</a>
        </h2>
    </div>
    <div class="hidden md:flex flex-1 justify-end gap-8">
        <div class="flex items-center gap-9">
            <a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="/#features">Features</a>
            <a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="/#pricing">Pricing</a>
            <a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="/#how_work">How it work</a>
            <a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('demo') }}">Demo</a>
        </div>
        <a href=" {{ route('register') }} " class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-6 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors">
            <span class="truncate">Start Free Trial</span>
        </a>
    </div>
    <div class="md:hidden flex items-center">
        <button class="text-slate-900 dark:text-slate-100">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </div>
</header>
