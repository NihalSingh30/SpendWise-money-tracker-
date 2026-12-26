<?php

namespace Tests\Feature;

use Tests\TestCase;

class PreviewPagesTest extends TestCase
{
    public function test_preview_pages_render(): void
    {
        foreach (['/', '/login', '/register', '/dashboard', '/transactions', '/transactions/create', '/transactions/detail?id=1', '/transactions/edit?id=1', '/budgets', '/analytics?period=weekly', '/spending-control', '/profile', '/admin', '/admin/users', '/admin/categories', '/admin/analytics'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/dashboard')->assertSee('Masih aman dibelanjakan hari ini');
    }

    public function test_transaction_can_be_added_to_preview(): void
    {
        $this->post('/preview/transaction-save', [
            'type' => 'expense', 'category' => 1, 'amount' => 25000,
            'date' => now('Asia/Jakarta')->toDateString(), 'description' => 'Makan pagi',
        ])->assertRedirect();
        $this->get('/transactions')->assertSee('Makan pagi');
    }

    public function test_budget_allocation_cannot_exceed_monthly_budget(): void
    {
        $this->post('/preview/budget-save', [
            'budget' => 100000, 'scope' => 'month', 'allocations' => [1 => 150000],
        ])->assertSessionHasErrors('budget');
    }

    public function test_new_preview_can_start_without_budget(): void
    {
        $this->post('/preview/register', [
            'name' => 'Raka', 'email' => 'raka@example.com',
            'password' => 'preview123', 'password_confirmation' => 'preview123',
        ])->assertRedirect();
        $this->get('/dashboard')->assertSee('Atur budget dulu');
    }
}
