@props(['steps' => [], 'currentStep' => 1])

<div class="relative mb-10 overflow-x-auto pb-2">
    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-0.5 bg-border -z-10"></div>
    <!-- Active Progress Bar -->
    <div class="absolute left-0 top-1/2 -translate-y-1/2 h-0.5 bg-primary-blue transition-all duration-300 -z-10" 
         style="width: {{ count($steps) > 1 ? (($currentStep - 1) / (count($steps) - 1) * 100) : 0 }}%"></div>

    <div class="flex justify-between min-w-[560px] sm:min-w-0">
        @foreach($steps as $index => $step)
            @php
                $stepNumber = $index + 1;
                $isCompleted = $stepNumber < $currentStep;
                $isActive = $stepNumber === $currentStep;
                $isUpcoming = $stepNumber > $currentStep;
            @endphp
            <div class="flex flex-col items-center relative">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm border-2 transition-colors bg-surface
                    {{ $isCompleted ? 'border-primary-blue bg-primary-blue text-white' : '' }}
                    {{ $isActive ? 'border-primary-blue text-primary-blue ring-4 ring-light-blue' : '' }}
                    {{ $isUpcoming ? 'border-border text-text-secondary' : '' }}
                ">
                    @if($isCompleted)
                        <i data-lucide="check" class="w-5 h-5"></i>
                    @else
                        {{ $stepNumber }}
                    @endif
                </div>
                <div class="absolute top-12 w-28 text-center text-xs font-medium leading-tight
                    {{ $isActive || $isCompleted ? 'text-primary-navy' : 'text-text-secondary' }}">
                    {{ $step['label'] }}
                </div>
            </div>
        @endforeach
    </div>
</div>
