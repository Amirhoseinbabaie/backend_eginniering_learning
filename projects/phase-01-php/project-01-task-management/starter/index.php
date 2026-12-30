<?php

declare(strict_types=1);

Enum Priority: string
{
    case LOW = "low";
    case NORMAL = "normal";
    case HIGH = "high";
}

Enum Status: string
{
    case PENDING = "pending";
    case IN_PROGRESS = "in_progress";
    case COMPLETED = "completed";
}

interface TaskStorageInterface
{
    public function save(Task $task): Task;
    public function findById(string $id): ?Task;
    public function findAll(): array;
    public function delete(string $id): bool;
}

final class Task
{
    private string $id;
    private string $title;
    private ?string $description;
    private Status $status;
    private Priority $priority;
    private DateTimeImmutable $createdAt;

    public function __construct(
        string $id,
        string $title,
        ?string $description,
        Priority $priority
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = Status::PENDING;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPriority(): Priority
    {
        return $this->priority;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function changeStatus(Status $status): void
    {
        if ($this->status === Status::PENDING && $status === Status::COMPLETED) {
            throw new InvalidArgumentException("Task cannot be completed from pending status.");
        }
        
        if ($this->status === Status::IN_PROGRESS && $status === Status::PENDING) {
            throw new InvalidArgumentException("Task cannot be pending from in progress status.");
        }

        if ($this->status === Status::COMPLETED && $status === Status::PENDING) {
            throw new InvalidArgumentException("Task cannot be pending from completed status.");
        }
        
        if ($this->status === Status::COMPLETED && $status === Status::IN_PROGRESS) {
            throw new InvalidArgumentException("Task cannot be in progress from completed status.");
        }

        if ($this->status === Status::PENDING && $status === Status::PENDING) {
            throw new InvalidArgumentException("Task cannot be pending from pending status.");
        }

        if ($this->status === Status::IN_PROGRESS && $status === Status::IN_PROGRESS) {
            throw new InvalidArgumentException("Task cannot be in progress from in progress status.");
        }

        if ($this->status === Status::COMPLETED && $status === Status::COMPLETED) {
            throw new InvalidArgumentException("Task cannot be completed from completed status.");
        }

        if ($this->status === Status::COMPLETED) {
            throw new InvalidArgumentException("Task is completed.");
        }

        if ($this->status === Status::PENDING && $status === Status::IN_PROGRESS) {
            $this->status = $status;
        }

        if ($this->status === Status::IN_PROGRESS && $status === Status::COMPLETED) {
            $this->status = $status;
        }
    }

    public function setPriority(Priority $priority): void
    {
        $this->priority = $priority;
    }
}


class ArrayStorage implements TaskStorageInterface
{
    private array $tasks = [];

    public function save(Task $task) : Task
    {
        array_push($this->tasks, $task);
        return $task;
    }
    public function findAll() : array
    {
        return $this->tasks;
    }

    public function findById(string $id) : ?Task
    {
        foreach ($this->tasks as $task)
        {
            if ($task->getId() == $id)
                return $task;
        }
        return null;
    }
    public function delete(string $id) : bool
    {
        return true;
    }
}

final class TaskManager
{
    private TaskStorageInterface $storage;

    public function __construct(TaskStorageInterface $storage)
    {
        $this->storage = $storage;
    }

    function guidv4($data = null) {
        // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
        $data = $data ?? random_bytes(16);
        assert(strlen($data) == 16);

        // Set version to 0100
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        // Set bits 6-7 to 10
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        // Output the 36 character UUID.
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function create(
        string $title,
        ?string $description = null,
        Priority $priority = Priority::NORMAL,
    ): Task {
        if (trim($title) === "") {
            throw new InvalidArgumentException("Title is required.");
        }

        $task = new Task(
            $this->guidv4(),
            $title,
            $description,
            $priority
        );

        $this->storage->save($task);

        return $task;
    }

    public function changeStatus(string $id, Status $status): void
    {
        $task = $this->storage->findById($id);
        if ($task->getId() != null && $task->getId() === $id) {
            // Intentionally direct mutation; transition rules are incomplete.
            $task->changeStatus($status);

            return;
        }

        throw new RuntimeException("Task not found.");
    }

    /** @return list<Task> */
    public function all(): array
    {
        return $this->storage->findAll();
    }

    public function printAll(): void
    {
        $tasks = $this->storage->findAll();
        foreach ($tasks as $task) {
            echo sprintf(
                "#%d [%s] %s (priority: %s)\n",
                $task->getId(),
                $task->getStatus()->value,
                $task->getTitle(),
                $task->getPriority()->value
            );
        }
    }
}
$array_storage = new ArrayStorage();
$manager = new TaskManager($array_storage);

$first = $manager->create(
    "Review queue behavior",
    "Inspect state changes",
    Priority::HIGH
);

$manager->changeStatus($first->getId(), Status::IN_PROGRESS);

$manager->printAll();

echo $first->getId() . "\n";
echo $first->getTitle() . "\n";
echo $first->getDescription() . "\n";
echo $first->getPriority()->value . "\n";
echo $first->getStatus()->value . "\n";
echo $first->getCreatedAt()->format("Y-m-d H:i:s") . "\n";
echo $first->getCreatedAt()->format("Y-m-d H:i:s") . "\n";

exit;


