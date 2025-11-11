

class ExpenseForm {
    constructor(options) {
        this.opts = options.opts || { pmpi: {}, client: {} };
        this.map = options.map || {};
        this.form = $('#expense-form');
        this.billable = $('#billable-select');
        this.contract = $('#contract-select');
        this.typeSelect = $('#expense-type-select');
        this.clientId = $('#expense-client_id');
        
        this.init();
    }
    
    init() {
        this.initTypes();
        this.bindEvents();
        this.billable.trigger('change');
        if (this.contract.val()) {
            this.clientId.val(this.map[this.contract.val()] || '');
        }
    }
    
    initTypes() {
        this.typeSelect.empty().append($('<option>', { 
            value: '', 
            text: 'Select Expense Type' 
        }));
        
        $.each(this.opts.client, (k, x) => {
            this.typeSelect.append($('<option>', { 
                value: k, 
                text: x, 
                class: 'client-type' 
            }));
        });
        
        $.each(this.opts.pmpi, (k, x) => {
            this.typeSelect.append($('<option>', { 
                value: k, 
                text: x, 
                class: 'pmpi-type' 
            }));
        });
    }
    
    updateTypes() {
        const val = this.billable.val();
        const current = this.typeSelect.val();
        
        this.typeSelect.find('option:not(:first)').hide();
        
        if (val === 'client') {
            this.typeSelect.find('.client-type').show();
        } else if (val === 'pmpi') {
            this.typeSelect.find('.pmpi-type').show();
        }
        
        if (this.typeSelect.find(`option[value="${current}"]:visible`).length === 0) {
            this.typeSelect.val('');
        }
    }
    
    bindEvents() {
        this.billable.change(() => {
            const val = this.billable.val();
            const isClient = val === 'client';
            
            $('#contract-wrapper').toggle(isClient);
            this.contract.prop('required', isClient);
            
            if (val === 'pmpi') {
                this.contract.val('');
                this.clientId.val('');
            } else if (!isClient) {
                this.contract.val('');
            }
            
            this.updateTypes();
        });
        
        this.contract.change(() => {
            this.clientId.val(this.map[this.contract.val()] || '');
        });
        
        this.form.on('beforeSubmit', () => {
            return this.validateForm();
        });
    }
    
    validateForm() {
        const billVal = this.billable.val();
        
        if (!billVal) {
            alert('Please select a Billable type.');
            this.billable.focus();
            return false;
        }
        
        if (billVal === 'client') {
            const contVal = this.contract.val();
            if (!contVal) {
                alert('Please select a Clinic Group Contract.');
                this.contract.focus();
                return false;
            }
            
            this.clientId.val(this.map[contVal] || '');
            if (!this.clientId.val()) {
                alert('Invalid contract selection.');
                return false;
            }
        }
        
        return true;
    }
}

$(document).ready(function() {
    if (typeof expenseFormData !== 'undefined') {
        new ExpenseForm(expenseFormData);
    }
});