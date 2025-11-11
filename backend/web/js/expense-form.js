

class ExpenseForm {
    constructor(options) {
        this.opts = options.opts || { pmpi: {}, client: {} };
        this.map = options.map || {};
        this.providerContractsUrl = options.providerContractsUrl || '';
        this.form = $('#expense-form');
        this.billable = $('#billable-select');
        this.contract = $('#contract-select');
        this.typeSelect = $('#expense-type-select');
        this.clientId = $('#expense-client_id');
        this.providerField = $('.expense-expense_report_by_user');
        this.initialContractId = this.contract.val();
        
        this.init();
    }
    
    init() {
        this.initTypes();
        this.bindEvents();
        this.initializeProviderContracts();
        this.billable.trigger('change');
        if (this.contract.val()) {
            this.clientId.val(this.map[this.contract.val()] || '');
        }
    }
    
    initializeProviderContracts() {
        const providerId = this.providerField.val();
        const billableType = this.billable.val();
        
        if (providerId && billableType === 'client') {
            this.loadProviderContracts(providerId, this.initialContractId);
        } else if (billableType === 'client' && !providerId) {
            this.disableContractDropdown('Select a provider first');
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
            } else if (isClient) {
                const providerId = this.providerField.val();
                if (providerId) {
                    this.loadProviderContracts(providerId);
                } else {
                    this.disableContractDropdown('Select a provider first');
                }
            } else {
                this.contract.val('');
            }
            
            this.updateTypes();
        });
        
        this.contract.change(() => {
            const selectedOption = this.contract.find('option:selected');
            const clientId = selectedOption.data('client-id');
            this.clientId.val(clientId || '');
        });
        
        this.providerField.on('change', () => {
            const providerId = this.providerField.val();
            const billableType = this.billable.val();
            if (providerId && billableType === 'client') {
                this.loadProviderContracts(providerId);
            }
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
            
            const selectedOption = this.contract.find('option:selected');
            const clientId = selectedOption.data('client-id');
            this.clientId.val(clientId || '');
            
            if (!this.clientId.val()) {
                alert('Invalid contract selection.');
                return false;
            }
        }
        
        return true;
    }
    
   
    loadProviderContracts(providerId, selectContractId = null) {
        if (!providerId || !this.providerContractsUrl) {
            this.resetContractDropdown();
            return;
        }
        
        this.contract.html('<option value="">Loading...</option>').prop('disabled', true);
        
        $.ajax({
            url: this.providerContractsUrl,
            type: 'GET',
            data: { providerId: providerId },
            success: (response) => {
                this.handleContractsLoaded(response, selectContractId);
            },
            error: () => {
                this.contract.html('<option value="">Error loading contracts</option>').prop('disabled', true);
            }
        });
    }
    
    
    handleContractsLoaded(response, selectContractId = null) {
        this.contract.html('<option value="">Select Contract</option>');
        
        if (response.contracts && response.contracts.length > 0) {
            response.contracts.forEach((contract) => {
                const option = $('<option>', {
                    value: contract.id,
                    text: contract.title,
                    'data-client-id': contract.client_id
                });
                
                if (selectContractId && contract.id == selectContractId) {
                    option.prop('selected', true);
                }
                
                this.contract.append(option);
            });
            
            this.contract.prop('disabled', false);
            
            response.contracts.forEach((contract) => {
                this.map[contract.id] = contract.client_id;
            });
            
            if (selectContractId) {
                this.contract.trigger('change');
            }
        } else {
            this.disableContractDropdown('No contracts available for this provider');
        }
    }
    
    
    disableContractDropdown(message) {
        this.contract.html(`<option value="">${message}</option>`).prop('disabled', true);
    }
    
   
    resetContractDropdown() {
        this.contract.html('<option value="">Select Contract</option>').prop('disabled', false);
    }
}

$(document).ready(function() {
    if (typeof expenseFormData !== 'undefined') {
        new ExpenseForm(expenseFormData);
    }
});