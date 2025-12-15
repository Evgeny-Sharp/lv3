<?php

abstract class Animal {
    protected string $name;
    protected int $age;
    protected string $species;

    public function __construct(string $name, int $age, string $species) {
        $this->name = $name;
        $this->age = $age;
        $this->species = $species;
    }

    abstract public function makeSound(): void;

    public function getInfo(): string {
        return "Имя: $this->name, Вид: $this->species, Возраст: $this->age лет.";
    }
}

class Dog extends Animal {
    private string $breed;

    public function __construct(string $name, int $age, string $breed) {
        parent::__construct($name, $age, 'Собака');
        $this->breed = $breed;
    }

    public function makeSound(): void {
        echo "Гав-гав!\n";
    }

    public function getInfo(): string {
        return parent::getInfo() . " Порода: $this->breed.";
    }
}

class Cat extends Animal {
    private string $color;

    public function __construct(string $name, int $age, string $color) {
        parent::__construct($name, $age, 'Кошка');
        $this->color = $color;
    }

    public function makeSound(): void {
        echo "Мяу!\n";
    }

    public function getInfo(): string {
        return parent::getInfo() . " Цвет: $this->color.";
    }
}

class Zoo {
    private array $animals = [];

    public function addAnimal(Animal $animal): void {
        $this->animals[] = $animal;
    }

    public function listAnimals(): void {
        foreach ($this->animals as $animal) {
            echo $animal->getInfo() . "\n";
        }
    }

    public function animalSounds(): void {
        foreach ($this->animals as $animal) {
            $animal->makeSound();
        }
    }
}

$dog1 = new Dog("Шарик", 5, "Доберман");
$cat1 = new Cat("Барсик", 4, "Черный");

$zoo = new Zoo();
$zoo->addAnimal($dog1);
$zoo->addAnimal($cat1);

echo "Список животных в зоопарке:\n";
$zoo->listAnimals();

echo "\nЗвуки животных:\n";
$zoo->animalSounds();

?>