@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Analytics Dashboard</h1>
            <p class="text-gray-600">Usage statistics and insights for the FAQ Bot</p>
        </div>

        <!-- Time Period Selector -->
        <div class="bg-white p-4 rounded-lg shadow-sm border mb-6">
            <div class="flex items-center space-x-4">
                <label class="text-sm font-medium text-gray-700">Time Period:</label>
                <select class="border border-gray-300 rounded-md px-3 py-2 text-sm">
                    <option value="7">Last 7 days</option>
                    <option value="30" selected>Last 30 days</option>
                    <option value="90">Last 90 days</option>
                    <option value="365">Last year</option>
                </select>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    Apply
                </button>
            </div>
        </div>

        <!-- Analytics Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Daily Query Trends -->
            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Daily Query Trends</h3>
                </div>
                <div class="p-6">
                    @if($analytics['daily_queries']->count() > 0)
                        <div class="space-y-3">
                            @foreach($analytics['daily_queries']->take(10) as $day)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ Carbon\Carbon::parse($day->date)->format('M j, Y') }}</span>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, ($day->count / $analytics['daily_queries']->max('count')) * 100) }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900 w-8 text-right">{{ $day->count }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No query data available</p>
                    @endif
                </div>
            </div>

            <!-- Language Distribution -->
            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Language Distribution</h3>
                </div>
                <div class="p-6">
                    @if($analytics['language_distribution']->count() > 0)
                        <div class="space-y-4">
                            @php $total = $analytics['language_distribution']->sum('count'); @endphp
                            @foreach($analytics['language_distribution'] as $lang)
                                @php $percentage = round(($lang->count / $total) * 100, 1); @endphp
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm font-medium text-gray-900">
                                            {{ $lang->language === 'en' ? '🇬🇧 English' : '🇲🇾 Bahasa Malaysia' }}
                                        </span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-32 bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600 w-12 text-right">{{ $percentage }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No language data available</p>
                    @endif
                </div>
            </div>

            <!-- Department Usage -->
            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Department Usage</h3>
                </div>
                <div class="p-6">
                    @if($analytics['department_usage']->count() > 0)
                        <div class="space-y-3">
                            @php $maxUsage = $analytics['department_usage']->max('query_logs_count'); @endphp
                            @foreach($analytics['department_usage'] as $dept)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-900 truncate flex-1">{{ $dept->name }}</span>
                                    <div class="flex items-center space-x-2 ml-4">
                                        <div class="w-20 bg-gray-200 rounded-full h-2">
                                            <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $maxUsage > 0 ? min(100, ($dept->query_logs_count / $maxUsage) * 100) : 0 }}%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600 w-8 text-right">{{ $dept->query_logs_count }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No department data available</p>
                    @endif
                </div>
            </div>

            <!-- Response Types -->
            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Response Types</h3>
                </div>
                <div class="p-6">
                    @if($analytics['response_types']->count() > 0)
                        <div class="space-y-4">
                            @php $total = $analytics['response_types']->sum('count'); @endphp
                            @foreach($analytics['response_types'] as $type)
                                @php
                                    $percentage = round(($type->count / $total) * 100, 1);
                                    $color = $type->response_type === 'faq_match' ? 'green' : ($type->response_type === 'ai_response' ? 'blue' : 'yellow');
                                @endphp
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-900 capitalize">
                                        {{ str_replace('_', ' ', $type->response_type) }}
                                    </span>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-2">
                                            <div class="bg-{{ $color }}-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600 w-12 text-right">{{ $percentage }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-900">FAQ Match</span>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: 0%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600 w-12 text-right">0%</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-900">AI Response</span>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: 0%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600 w-12 text-right">0%</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-900">No Match</span>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-2">
                                            <div class="bg-yellow-600 h-2 rounded-full" style="width: 0%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600 w-12 text-right">0%</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-500 text-center py-4">No response data yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Hourly Activity -->
        <div class="mt-8 bg-white rounded-lg shadow-sm border">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Hourly Activity (Last 7 days)</h3>
            </div>
            <div class="p-6">
                @if($analytics['hourly_distribution']->count() > 0)
                    <div class="grid grid-cols-24 gap-1">
                        @for($hour = 0; $hour < 24; $hour++)
                            @php
                                $hourData = $analytics['hourly_distribution']->firstWhere('hour', $hour);
                                $count = $hourData ? $hourData->count : 0;
                                $maxCount = $analytics['hourly_distribution']->max('count') ?: 1;
                                $height = min(100, ($count / $maxCount) * 100);
                            @endphp
                            <div class="flex flex-col items-center">
                                <div class="w-full bg-gray-200 rounded-sm" style="height: 60px;">
                                    <div class="bg-blue-600 rounded-sm w-full" style="height: {{ $height }}%; margin-top: {{ 100 - $height }}%;"></div>
                                </div>
                                <span class="text-xs text-gray-500 mt-1">{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        @endfor
                    </div>
                    <div class="mt-4 text-center">
                        <span class="text-xs text-gray-500">Hour of day (24-hour format)</span>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No hourly activity data available</p>
                @endif
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border text-center">
                <div class="text-3xl font-bold text-blue-600">
                    {{ $analytics['daily_queries']->sum('count') }}
                </div>
                <div class="text-sm text-gray-600">Total Queries</div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border text-center">
                <div class="text-3xl font-bold text-green-600">
                    {{ round($analytics['daily_queries']->avg('count') ?? 0, 1) }}
                </div>
                <div class="text-sm text-gray-600">Avg. Daily Queries</div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border text-center">
                <div class="text-3xl font-bold text-purple-600">
                    {{ $analytics['department_usage']->count() }}
                </div>
                <div class="text-sm text-gray-600">Active Departments</div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border text-center">
                <div class="text-3xl font-bold text-yellow-600">
                    {{ $analytics['language_distribution']->count() }}
                </div>
                <div class="text-sm text-gray-600">Languages Used</div>
            </div>
        </div>
    </div>
</div>
@endsection
