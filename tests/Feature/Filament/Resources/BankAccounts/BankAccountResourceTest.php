<?php

namespace Tests\Feature\Filament\Resources\BankAccounts;

use Tests\TestCase;

class BankAccountResourceTest extends TestCase
{
    public function test_manual_create_and_edit_endpoints_are_not_available(): void
    {
        $this->get('/admin/bank-accounts/create')
            ->assertNotFound();

        $this->get('/admin/bank-accounts/1/edit')
            ->assertNotFound();
    }
}
