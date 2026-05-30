<?php include 'includes/header.php'; ?>

<style>
    .booking-container {
        max-width: 800px;
        margin: var(--space-6) auto;
    }
    
    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: var(--space-6);
        position: relative;
    }
    .step-indicator::before {
        content: '';
        position: absolute;
        top: 20px; left: 0; right: 0;
        height: 2px;
        background: var(--color-border);
        z-index: 0;
    }
    .step-item {
        position: relative;
        z-index: 1;
        text-align: center;
        background: var(--color-bg);
        padding: 0 var(--space-2);
    }
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-full);
        background: var(--color-border);
        color: var(--color-text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto var(--space-2);
        font-weight: 600;
        border: 4px solid var(--color-bg);
    }
    .step-item.active .step-circle {
        background: var(--color-primary);
        color: var(--color-surface);
    }
    .step-item.completed .step-circle {
        background: var(--color-success);
        color: var(--color-surface);
    }
    .step-title {
        font-weight: 500;
        font-size: var(--font-size-sm);
        color: var(--color-text-muted);
    }
    .step-item.active .step-title {
        color: var(--color-primary);
        font-weight: 600;
    }
    
    .booking-card {
        background: var(--color-surface);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: var(--space-4);
        margin-bottom: var(--space-4);
    }
    
    .calendar-mockup {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
        text-align: center;
        margin: var(--space-4) 0;
    }
    .cal-day-header { font-weight: 600; font-size: 14px; color: var(--color-text-muted); }
    .cal-day { 
        padding: var(--space-2) 0; 
        border-radius: var(--radius-sm);
        border: 1px solid var(--color-border);
        cursor: pointer;
    }
    .cal-day.unavailable { background: var(--color-bg); color: var(--color-text-muted); text-decoration: line-through; cursor: not-allowed; }
    .cal-day.selected { background: var(--color-primary); color: var(--color-surface); border-color: var(--color-primary); }
    
    .time-slots {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: var(--space-2);
    }
    .time-slot {
        padding: var(--space-2);
        text-align: center;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-sm);
        cursor: pointer;
    }
    .time-slot.selected {
        background: var(--color-primary-light);
        border-color: var(--color-primary);
        color: var(--color-primary-dark);
        font-weight: 600;
    }
    
    .property-summary {
        display: flex;
        gap: var(--space-3);
        padding-bottom: var(--space-3);
        border-bottom: 1px solid var(--color-border);
        margin-bottom: var(--space-3);
    }
    .summary-img {
        width: 100px;
        height: 80px;
        background: var(--color-border);
        border-radius: var(--radius-sm);
    }
    
    .payment-method {
        border: 1px solid var(--color-border);
        border-radius: var(--radius-md);
        padding: var(--space-3);
        margin-bottom: var(--space-2);
        display: flex;
        align-items: center;
        gap: var(--space-3);
        cursor: pointer;
    }
    .payment-method.active {
        border-color: var(--color-primary);
        background: var(--color-primary-light);
    }
</style>

<div class="container booking-container">
    <h1 class="text-center">Book a Viewing</h1>
    <p class="text-center" style="margin-bottom: var(--space-6);">Request a viewing appointment with the landlord.</p>
    
    <!-- Step Indicator -->
    <div class="step-indicator" style="max-width: 400px; margin: 0 auto var(--space-6);">
        <div class="step-item completed">
            <div class="step-circle"><i data-lucide="check"></i></div>
            <div class="step-title">Select Date</div>
        </div>
        <div class="step-item active">
            <div class="step-circle">2</div>
            <div class="step-title">Confirm Request</div>
        </div>
    </div>
    
    <div class="booking-card">
        <h2>Review Your Request</h2>
        
        <div class="property-summary mt-4">
            <div class="summary-img"></div>
            <div>
                <h3 style="font-size: var(--font-size-lg);">Modern 2-Bedroom Apartment</h3>
                <p style="margin-bottom: 4px;"><i data-lucide="map-pin" style="width: 14px;"></i> Beach Road, Takoradi</p>
                <p style="font-size: var(--font-size-sm);">Landlord: Kwame Asante <span class="badge badge-verified" style="font-size: 10px; padding: 2px 6px;">Verified</span></p>
            </div>
        </div>
        
        <div class="d-flex justify-between align-center" style="margin-bottom: var(--space-2);">
            <div style="font-weight: 500;">Viewing Date & Time</div>
            <div style="text-align: right;">
                <div>Wednesday, 15 May 2026</div>
                <div style="color: var(--color-primary); font-weight: 600;">10:00 AM - 11:00 AM</div>
            </div>
        </div>
        <div class="d-flex justify-between align-center" style="margin-bottom: var(--space-4);">
            <div style="font-weight: 500;">Request Status</div>
            <div style="text-align: right; color: var(--color-primary); font-weight: 600;">Pending Landlord Approval</div>
        </div>
    </div>
    
    <div class="booking-card">
        <label class="checkbox-group" style="font-size: 14px; margin-bottom: var(--space-4);">
            <input type="checkbox"> I agree to the <a href="#">Terms of Use</a> and <a href="#">Viewing Policy</a>.
        </label>
        
        <button class="btn btn-primary" style="width: 100%; height: 56px; font-size: 16px;">Confirm Viewing Request</button>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
