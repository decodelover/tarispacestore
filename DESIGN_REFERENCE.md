# Syre Bijouteries - Visual Reference Guide

## 🎨 Color Palette

### Primary Colors
```
Gold Primary:      #D4AF37
Gold Secondary:    #FFD700
Black:             #000000
White:             #FFFFFF
```

### Secondary Colors
```
Dark Gray:         #1F2937
Light Gray:        #F3F4F6
Error Red:         #EF4444
Success Green:     #10B981
Warning Yellow:    #FBBF24
```

---

## 📐 Typography Scale

### Headings (Playfair Display)
```
H1: 48px / 3rem     (Hero, page titles)
H2: 36px / 2.25rem  (Section headers)
H3: 24px / 1.5rem   (Subsections)
H4: 20px / 1.25rem  (Card titles)
```

### Body Text (Inter)
```
Large:   18px / 1.125rem
Normal:  16px / 1rem (default)
Small:   14px / 0.875rem
Tiny:    12px / 0.75rem
```

### Font Weights
```
Light:   300
Regular: 400
Medium:  500
Semibold: 600
Bold:    700
```

---

## 📏 Spacing Scale

### Margin & Padding
```
xs:  4px   (0.25rem)
sm:  8px   (0.5rem)
md:  16px  (1rem)
lg:  24px  (1.5rem)
xl:  32px  (2rem)
2xl: 48px  (3rem)
3xl: 64px  (4rem)
4xl: 80px  (5rem)
5xl: 96px  (6rem)
```

---

## 🎯 Component Sizes

### Buttons
```
Small:     32px height, 12px padding
Medium:    40px height, 16px padding (default)
Large:     48px height, 20px padding
```

### Icons
```
Small:   16px / 1rem
Medium:  24px / 1.5rem (default)
Large:   32px / 2rem
XL:      48px / 3rem
```

### Cards
```
Width:       280px - 400px
Height:      auto (content-based)
Radius:      12px
Shadow:      0 4px 6px rgba(0,0,0,0.1)
```

---

## 🌈 Animation Timings

### Duration
```
Fast:    0.3s (interactions)
Normal:  0.8s (transitions)
Slow:    2s   (loops)
Very Slow: 7s (background animations)
```

### Easing Functions
```
ease-out:        Quick start, slow end
ease-in:         Slow start, quick end
ease-in-out:     Slow start and end
cubic-bezier:    Custom curves
```

### Common Animations
```
Blob:        7s infinite
Float:       6s ease-in-out infinite
Fade-in:     0.8s ease-out
Countdown:   1s updates
Bounce:      2s infinite
```

---

## 📱 Responsive Breakpoints

### Tailwind CSS Breakpoints
```
Mobile:  < 640px
Small:   640px - 767px
Medium:  768px - 1023px
Large:   1024px - 1279px
XL:      1280px - 1535px
2XL:     > 1536px
```

### Grid Layouts
```
Mobile:   1 column
Tablet:   2 columns
Desktop:  3-4 columns
```

---

## 🎬 Keyframe Definitions

### Blob Animation
```css
@keyframes blob {
    0%, 100% {
        transform: translate(0, 0) scale(1);
    }
    25% {
        transform: translate(20px, -50px) scale(1.1);
    }
    50% {
        transform: translate(-20px, 20px) scale(0.9);
    }
    75% {
        transform: translate(50px, 50px) scale(1.05);
    }
}
Duration: 7s infinite
```

### Float Animation
```css
@keyframes float {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-30px) rotate(10deg);
    }
}
Duration: 6s ease-in-out infinite
```

### Fade In Animation
```css
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
Duration: 0.8s ease-out
```

---

## 🎨 Gradient Examples

### Gold Gradient
```css
background: linear-gradient(135deg, #D4AF37 0%, #FFD700 100%);
```
Used on: Buttons, badges, highlights

### Dark Gold Gradient
```css
background: linear-gradient(135deg, #1a1410 0%, #3a3530 100%);
```
Used on: Flash sale section, premium areas

### Overlay Gradient
```css
background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, rgba(255, 215, 0, 0.03) 100%);
```
Used on: Backgrounds, subtle overlays

---

## 🎯 Shadow System

### Subtle Shadow
```css
box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
```
Used on: Small elements, inputs

### Medium Shadow
```css
box-shadow: 0 10px 25px rgba(212, 175, 55, 0.15);
```
Used on: Cards, product containers

### Strong Shadow
```css
box-shadow: 0 20px 40px rgba(212, 175, 55, 0.2);
```
Used on: Hover states, lifted elements

---

## 🔘 Button States

### Normal State
```css
background: linear-gradient(135deg, #D4AF37 0%, #FFD700 100%);
color: #000;
box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
```

### Hover State
```css
transform: translateY(-2px);
box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
```

### Active State
```css
transform: translateY(0);
box-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);
```

### Disabled State
```css
opacity: 0.5;
cursor: not-allowed;
transform: none;
```

---

## 🎭 Hover Effects

### Lift Effect
```css
transform: translateY(-10px);
box-shadow: 0 15px 40px rgba(212, 175, 55, 0.2);
transition: all 0.3s ease;
```

### Scale Effect
```css
transform: scale(1.05);
transition: transform 0.3s ease;
```

### Glow Effect
```css
box-shadow: 0 0 25px rgba(212, 175, 55, 0.5);
transition: box-shadow 0.3s ease;
```

---

## 📊 Layout Grid

### Desktop (1440px)
```
Container: max-width 1200px
Columns:   12 columns
Gutter:    24px
```

### Tablet (768px)
```
Container: max-width 960px
Columns:   12 columns
Gutter:    20px
```

### Mobile (375px)
```
Container: full width - 16px padding
Columns:   12 columns
Gutter:    16px
```

---

## 🎬 Loading State

### Spinner Animation
```css
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.spinner {
    border: 4px solid rgba(212, 175, 55, 0.1);
    border-top: 4px solid #D4AF37;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
}
```

---

## 🎨 Form Elements

### Input Field
```css
padding: 12px 16px;
border: 1px solid #D1D5DB;
border-radius: 6px;
font-size: 16px;
transition: border-color 0.3s ease;
```

### Input Focus
```css
border-color: #D4AF37;
box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
```

### Label
```css
font-size: 14px;
font-weight: 600;
color: #374151;
margin-bottom: 8px;
```

---

## 🏷️ Badge Styles

### Category Badge
```css
background-color: #D4AF37;
color: white;
padding: 6px 12px;
border-radius: 20px;
font-size: 12px;
font-weight: 600;
```

### Status Badge
```css
padding: 8px 12px;
border-radius: 6px;
font-size: 14px;
font-weight: 500;
```

### Discount Badge
```css
background-color: #EF4444;
color: white;
```

---

## 📱 Mobile Considerations

### Touch Targets
```
Minimum: 44px × 44px
Recommended: 48px × 48px
Spacing: 16px between targets
```

### Text Sizes
```
Body: 16px minimum
Links: 16px minimum
Buttons: 16px minimum
Small text: 14px (captions only)
```

### Orientation
```
Portrait: Optimized layout
Landscape: Adjusted spacing
SafeArea: Respected on notched devices
```

---

## ♿ Accessibility

### Color Contrast
```
Normal text:    4.5:1 ratio minimum
Large text:     3:1 ratio minimum
UI Components:  3:1 ratio minimum
```

### Focus States
```
Visible outline: 2px solid #D4AF37
Offset: 2px from element
High contrast: Gold on white/dark
```

### Semantic HTML
```
<header>    - Page header
<nav>       - Navigation
<main>      - Main content
<section>   - Content sections
<article>   - Articles
<footer>    - Page footer
<button>    - Buttons
<a>         - Links
```

---

## 🖼️ Image Guidelines

### Hero Images
```
Size: 1920px × 1080px minimum
Format: JPG, WebP
Optimization: 80-90% quality
```

### Product Images
```
Size: 600px × 600px minimum
Format: JPG, PNG, WebP
Background: White or transparent
Optimization: 70-80% quality
```

### Gallery Images
```
Size: 800px × 600px minimum
Format: JPG, PNG, WebP
Aspect ratio: 4:3 or 16:9
Optimization: 70% quality
```

---

## 📦 File Organization

### CSS Organization
```
1. Variables & Resets
2. Typography
3. Colors & Gradients
4. Spacing Utilities
5. Animations
6. Components
7. Layout
8. Responsive
```

### JavaScript Organization
```
1. Utility Functions
2. Cart Operations
3. Wishlist Management
4. Animation Functions
5. Modal Handlers
6. Form Handlers
7. Event Listeners
8. Initialization
```

---

## 🚀 Performance Targets

### Page Load
```
Target: < 2 seconds
Images: < 1 second
CSS: Loaded inline (header)
JS: Deferred loading (before </body>)
```

### Animation Performance
```
FPS: 60fps target
GPU acceleration: Yes
Motion reduce: Respected
```

### Mobile Performance
```
Load: < 3 seconds
Interaction: < 100ms
Paint: < 16ms (60fps)
```

---

This visual reference guide helps maintain consistency throughout the Syre Bijouteries website design and implementation.

**Version**: 2.0  
**Last Updated**: January 2026  
**Status**: ✅ Complete


