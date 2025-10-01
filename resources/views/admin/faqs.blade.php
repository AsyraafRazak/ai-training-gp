@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">FAQ Management</h1>
                <p class="text-gray-600">Manage frequently asked questions and answers</p>
            </div>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                Add New FAQ
            </button>
        </div>

        <!-- Filter Controls -->
        <div class="bg-white p-4 rounded-lg shadow-sm border mb-6">
            <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-64">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search FAQs</label>
                    <input type="text" class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="Search questions or answers...">
                </div>
                <div class="min-w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-32">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                    <select class="w-full border border-gray-300 rounded-md px-3 py-2">
                        <option value="">Both</option>
                        <option value="en">English</option>
                        <option value="ms">Bahasa Malaysia</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm">
                        Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- FAQs List -->
        <div class="bg-white rounded-lg shadow-sm border">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-900">All FAQs ({{ $faqs->total() }})</h3>
            </div>

            @if($faqs->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($faqs as $faq)
                        <div class="p-6 hover:bg-gray-50">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="mb-3">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $faq->department->name }}
                                            </span>
                                            @if($faq->is_active)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    Inactive
                                                </span>
                                            @endif
                                        </div>

                                        <!-- English Version -->
                                        <div class="mb-4">
                                            <h4 class="text-base font-semibold text-gray-900 mb-2">
                                                🇬🇧 {{ $faq->question_en }}
                                            </h4>
                                            <p class="text-sm text-gray-600">{{ Str::limit($faq->answer_en, 150) }}</p>
                                        </div>

                                        <!-- Bahasa Malaysia Version -->
                                        @if($faq->question_ms)
                                            <div>
                                                <h4 class="text-base font-semibold text-gray-900 mb-2">
                                                    🇲🇾 {{ $faq->question_ms }}
                                                </h4>
                                                <p class="text-sm text-gray-600">{{ Str::limit($faq->answer_ms, 150) }}</p>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center text-xs text-gray-500 space-x-4">
                                        <span>Created: {{ $faq->created_at->format('M j, Y') }}</span>
                                        <span>Updated: {{ $faq->updated_at->format('M j, Y') }}</span>
                                        <span>Usage: {{ $faq->usage_count ?? 0 }} times</span>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-2 ml-4">
                                    <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</button>
                                    <button class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="p-6 border-t">
                    {{ $faqs->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No FAQs</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating a new FAQ.</p>
                    <div class="mt-6">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            Add First FAQ
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
