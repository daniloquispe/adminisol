<?php

namespace App\Filament\Resources\PeruDistricts\Schemas;

use App\Models\PeruProvince;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PeruDistrictForm
{
	private static function provinces(string|null $departmentId): array
	{
		if (!$departmentId)
			return [];

		return PeruProvince::query()
			->select(['id', 'name'])
			->where('department_id', $departmentId)
			->pluck('name', 'id')
			->toArray();
	}

	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				Section::make('Basic info')
					->columns()
					->schema([
						Select::make('department_id')
							->label('Department')
							->relationship('department', 'name')
							->searchable()
							->preload()
							->required()
							->live(),
						Select::make('province_id')
							->label('Province')
							->options(fn(Get $get) => self::provinces($get('department_id')))
							->required(),
						TextInput::make('id')
							->label('ID')
							->required()
							->length(2),
						TextInput::make('name')
							->required(),
					]),
			]);
	}
}
