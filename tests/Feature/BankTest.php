<?php

namespace Tests\Feature;

use App\Models\Bank;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BankTest extends TestCase
{
    use RefreshDatabase;

    public function test_multiple_banks_can_be_saved_without_swift(): void
    {
        $firstBank = $this->makeBank('First Bank', '');
        $firstBank->save();

        $secondBank = $this->makeBank('Second Bank', '   ');
        $secondBank->save();

        $this->assertSame(2, Bank::count());
        $this->assertNull($firstBank->fresh()->swift);
        $this->assertNull($secondBank->fresh()->swift);
    }

    public function test_informed_swift_is_uppercased_and_remains_unique(): void
    {
        $bank = $this->makeBank('Bank With Swift', 'abc123');
        $bank->save();

        $this->assertSame('ABC123', $bank->fresh()->swift);

        $duplicateBank = $this->makeBank('Duplicate Swift Bank', 'ABC123');

        $this->expectException(QueryException::class);
        $duplicateBank->save();
    }

    private function makeBank(string $name, ?string $swift): Bank
    {
        $bank = new Bank();
        $bank->name = $name;
        $bank->swift = $swift;
        $bank->is_enabled = true;

        return $bank;
    }
}