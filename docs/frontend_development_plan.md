# Frontend Development Plan (No Authentication)
## FAQ Bot - Livewire + Laravel 12

**Project:** FAQ Bot for Department/Organization Users  
**Developer:** exatfrds67  
**Date:** 2025-10-01 (Revised)  
**Stack:** Laravel 12, Livewire 3, Tailwind CSS

---

## 1. Overview

The frontend will be built using **Laravel Livewire** to create reactive, dynamic components without requiring a separate JavaScript framework. The UI will be simple, clean, and mobile-responsive, supporting both **English** and **Bahasa Malaysia**.

**Key Changes:** Removed user authentication system entirely. The app will have:
- **Public FAQ Chat Interface** - Accessible to all users without login
- **Admin Panel** - Simple access without authentication for content management
- **Simplified Architecture** - Focus on core FAQ functionality

---

## 2. Frontend Architecture

### 2.1 Layout Structure

```
resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php          # Main layout (public access)
│   │   └── admin.blade.php        # Admin panel layout (no auth)
│   ├── livewire/
│   │   ├── chat-interface.blade.php
│   │   ├── admin/
│   │   │   ├── faq-manager.blade.php
│   │   │   ├── analytics-dashboard.blade.php
│   │   │   └── department-manager.blade.php
│   │   └── welcome.blade.php      # Landing page with chat
│   ├── components/
│   │   ├── navbar.blade.php
│   │   ├── admin-sidebar.blade.php
│   │   ├── language-switcher.blade.php
│   │   └── loading-spinner.blade.php
│   └── admin/
│       └── dashboard.blade.php    # Admin entry point
```

---

## 3. Development Phases

### Phase 1: Setup & Base Layouts (Days 1-2)
- [ ] Install and configure Tailwind CSS
- [ ] Create public app layout (no authentication)
- [ ] Create admin layout (simple access, no auth)
- [ ] Setup navigation components
- [ ] Configure multilingual support (EN/BM)
- [ ] Create language switcher component

### Phase 2: User-Facing Chat Interface (Days 3-5)
- [ ] Create Livewire component: `ChatInterface`
- [ ] Build chat UI (message list, input box)
- [ ] Implement real-time message updates
- [ ] Add typing indicator
- [ ] Style AI-generated vs database responses differently
- [ ] Add session-based conversation history
- [ ] Implement language detection

### Phase 3: Database & Models (Days 6-7)
- [ ] Create FAQ model and migration
- [ ] Create Department model and migration
- [ ] Create QueryLog model for analytics
- [ ] Setup database seeders for sample data
- [ ] Create model relationships

### Phase 4: Admin Dashboard - FAQ Management (Days 8-11)
- [ ] Create `FaqManager` Livewire component
- [ ] Build CRUD interface for FAQs
- [ ] Add search and filter functionality
- [ ] Implement bulk actions (import CSV)
- [ ] Create FAQ form with validation
- [ ] Add language toggle for FAQ entries
- [ ] Create simple admin routing (/admin)

### Phase 5: Admin Dashboard - Analytics (Days 12-14)
- [ ] Create `AnalyticsDashboard` Livewire component
- [ ] Display popular questions chart
- [ ] Show AI fallback rate
- [ ] List unanswered/low-confidence queries
- [ ] Add ability to convert AI answers to FAQs
- [ ] Implement date range filters

### Phase 6: Department Management (Days 15-17)
- [ ] Create `DepartmentManager` Livewire component
- [ ] Build department CRUD interface
- [ ] Add FAQ filtering by department
- [ ] Create department analytics view
- [ ] Implement bulk FAQ assignment to departments

### Phase 7: Polish & Responsive Design (Days 18-20)
- [ ] Mobile responsive testing and fixes
- [ ] Add loading states and transitions
- [ ] Implement error handling and user feedback
- [ ] Add accessibility features (ARIA labels)
- [ ] Browser compatibility testing
- [ ] Performance optimization

---

## 4. Key Livewire Components

### 4.1 Public Components

#### `ChatInterface` (app/Livewire/ChatInterface.php)
**Purpose:** Main chat interface for users  
**Features:**
- Real-time message submission
- Display conversation history
- Show typing indicator
- Distinguish database vs AI responses
- Language detection

**Properties:**
```php
public $messages = [];
public $userInput = '';
public $isLoading = false;
public $currentLanguage = 'en';
```

**Methods:**
- `sendMessage()`
- `clearChat()`
- `detectLanguage($text)`

---

### 4.2 Admin Components

#### `FaqManager` (app/Livewire/Admin/FaqManager.php)
**Purpose:** CRUD operations for FAQs (no authentication required)  
**Features:**
- List all FAQs with pagination
- Create/Edit/Delete FAQs
- Filter by department and language
- Import from CSV
- Simple admin access via /admin route

**Properties:**
```php
public $faqs;
public $question = '';
public $answer = '';
public $language = 'en';
public $departmentId;
public $editing = false;
```

#### `AnalyticsDashboard` (app/Livewire/Admin/AnalyticsDashboard.php)
**Purpose:** Display FAQ usage statistics (public admin access)  
**Features:**
- Chart.js integration for visualizations
- Top 10 questions
- AI fallback percentage
- Unanswered queries list
- No login required

#### `DepartmentManager` (app/Livewire/Admin/DepartmentManager.php)
**Purpose:** Department management (simplified admin access)  
**Features:**
- Create/Edit departments
- View department statistics
- Assign FAQs to departments
- Simple admin interface

---

## 5. UI/UX Design Guidelines

### 5.1 Color Scheme (Malaysia Context)
- **Primary:** Blue (`#0D47A1`) - Trust, professionalism
- **Secondary:** Yellow (`#FFC107`) - Malaysian national color
- **Success:** Green (`#4CAF50`)
- **Warning:** Amber (`#FF9800`)
- **Danger:** Red (`#F44336`)
- **Background:** Light gray (`#F5F5F5`)

### 5.2 Typography
- **Font:** Inter or System UI fonts
- **Sizes:**
  - Headings: 2xl, xl, lg
  - Body: base (16px)
  - Small: sm, xs

### 5.3 Chat Interface Design
```
┌─────────────────────────────────────┐
│  FAQ Bot         🌐 EN | BM    [≡]  │
├─────────────────────────────────────┤
│                                     │
│  ┌─────────────────────────────┐   │
│  │ User: How to reset password? │   │
│  └─────────────────────────────┘   │
│                                     │
│   ┌───────────────────────────────┐ │
│   │ Bot: To reset your password...│ │
│   │ [Database Answer]             │ │
│   └───────────────────────────────┘ │
│                                     │
│   ┌───────────────────────────────┐ │
│   │ AI: Based on my knowledge...  │ │
│   │ ⚠️ AI-Generated Answer        │ │
│   └───────────────────────────────┘ │
│                                     │
├─────────────────────────────────────┤
│ [Type your question here...    ] [→]│
└─────────────────────────────────────┘
```

### 5.4 Admin Dashboard Layout
```
┌──────────────────────────────────────────┐
│  [Logo]  FAQ Bot Admin    [User] [Logout]│
├────┬─────────────────────────────────────┤
│    │  Dashboard                          │
│ D  │  ┌──────┐ ┌──────┐ ┌──────┐        │
│ A  │  │ 1,234│ │  89% │ │  156 │        │
│ S  │  │ FAQs │ │ Match│ │ AI   │        │
│ H  │  └──────┘ └──────┘ └──────┘        │
│    │                                     │
│ F  │  Top Questions Chart                │
│ A  │  [Chart.js Visualization]           │
│ Q  │                                     │
│    │  Recent AI Answers                  │
│ A  │  [Table with approve/reject]        │
│ N  │                                     │
│ A  │                                     │
│ L  │                                     │
│    │                                     │
└────┴─────────────────────────────────────┘
```

---

## 6. Tailwind Configuration

### 6.1 Custom Theme
```javascript
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      colors: {
        primary: '#0D47A1',
        secondary: '#FFC107',
        'chat-user': '#E3F2FD',
        'chat-bot': '#F5F5F5',
        'chat-ai': '#FFF9C4',
      },
    },
  },
}
```

---

## 7. Testing Strategy

### 7.1 Component Testing
- [ ] Test each Livewire component in isolation
- [ ] Verify property binding
- [ ] Test method execution
- [ ] Validate form submissions

### 7.2 Browser Testing
- [ ] Chrome/Edge (latest)
- [ ] Firefox (latest)
- [ ] Safari (macOS/iOS)
- [ ] Mobile browsers (Android/iOS)

### 7.3 Responsive Testing
- [ ] Mobile (320px - 767px)
- [ ] Tablet (768px - 1023px)
- [ ] Desktop (1024px+)

---

## 8. Performance Optimization

- [ ] Lazy load Livewire components
- [ ] Optimize images (WebP format)
- [ ] Minimize CSS/JS bundles
- [ ] Implement caching strategies
- [ ] Use `wire:poll` sparingly
- [ ] Debounce search inputs

---

## 9. Accessibility (WCAG 2.1 AA)

- [ ] Semantic HTML5 elements
- [ ] ARIA labels for interactive elements
- [ ] Keyboard navigation support
- [ ] Color contrast ratio ≥ 4.5:1
- [ ] Focus indicators
- [ ] Screen reader compatibility

---

## 10. Deliverables

1. ✅ Fully functional user chat interface
2. ✅ Admin dashboard for FAQ management
3. ✅ Analytics dashboard
4. ✅ Super admin department management
5. ✅ Multilingual support (EN/BM)
6. ✅ Responsive design for all screen sizes
7. ✅ Component documentation

---

## 11. Timeline Summary

| Phase | Duration | Deliverable |
|-------|----------|-------------|
| Phase 1 | 2 days | Base layouts & setup |
| Phase 2 | 3 days | Chat interface |
| Phase 3 | 2 days | Auth system |
| Phase 4 | 4 days | FAQ management |
| Phase 5 | 3 days | Analytics |
| Phase 6 | 3 days | Super admin features |
| Phase 7 | 3 days | Polish & testing |
| **Total** | **20 days** | Complete frontend |

---

## 12. Resources Required

- **Developer:** 1 full-time (exatfrds67)
- **Designer:** 0.5 (for UI mockups and asset creation)
- **QA Tester:** 0.5 (for final testing phase)

---

## 13. Risk Mitigation

| Risk | Mitigation |
|------|------------|
| Livewire learning curve | Allocate extra time for Phase 2 |
| Translation accuracy | Work with native BM speaker |
| Browser compatibility | Test early and often |
| Performance issues | Implement optimization from start |

---

## 14. Next Steps

1. Get approval on this plan
2. Create GitHub repository
3. Initialize Laravel 12 project
4. Install Livewire and Tailwind
5. Begin Phase 1 development
