<?php

declare(strict_types=1);

namespace App\Infrastructure\Config;

use App\Application\Mappers\AplicacionMapper;
use App\Application\Mappers\UserMapper;
use App\Application\Ports\In\CreateAplicacionUseCase;
use App\Application\Ports\In\CreateUserUseCase;
use App\Application\Ports\In\DeleteAplicacionUseCase;
use App\Application\Ports\In\DeleteUserUseCase;
use App\Application\Ports\In\GetAllAplicacionesUseCase;
use App\Application\Ports\In\GetAllUsersUseCase;
use App\Application\Ports\In\GetAplicacionByIdUseCase;
use App\Application\Ports\In\GetUserByIdUseCase;
use App\Application\Ports\In\LoginUseCase;
use App\Application\Ports\In\UpdateAplicacionUseCase;
use App\Application\Ports\In\UpdateUserUseCase;
use App\Application\Services\CreateAplicacionService;
use App\Application\Services\CreateUserService;
use App\Application\Services\DeleteAplicacionService;
use App\Application\Services\DeleteUserService;
use App\Application\Services\GetAllAplicacionesService;
use App\Application\Services\GetAllUsersService;
use App\Application\Services\GetAplicacionByIdService;
use App\Application\Services\GetUserByIdService;
use App\Application\Services\LoginService;
use App\Application\Services\UpdateAplicacionService;
use App\Application\Services\UpdateUserService;
use App\Domain\Ports\Out\GetUserByIdPort;
use App\Domain\Ports\Out\TokenVerifierPort;
use App\Infrastructure\Adapters\Out\Persistence\Mappers\AplicacionPersistenceMapper;
use App\Infrastructure\Adapters\Out\Persistence\Mappers\UserPersistenceMapper;
use App\Infrastructure\Adapters\Out\Persistence\Repositories\PdoAplicacionRepository;
use App\Infrastructure\Adapters\Out\Persistence\Repositories\PdoUserRepository;
use App\Infrastructure\Adapters\Out\Security\BcryptPasswordHasher;
use App\Infrastructure\Adapters\Out\Security\JwtSettings;
use App\Infrastructure\Adapters\Out\Security\JwtTokenService;
use PDO;

/**
 * Raiz de composicion (inyeccion de dependencias manual): aqui, y solo aqui,
 * se conecta cada puerto con su adaptador.
 */
final class Services
{
    public readonly LoginUseCase $login;
    public readonly CreateUserUseCase $createUser;
    public readonly UpdateUserUseCase $updateUser;
    public readonly DeleteUserUseCase $deleteUser;
    public readonly GetUserByIdUseCase $getUserById;
    public readonly GetAllUsersUseCase $getAllUsers;
    public readonly CreateAplicacionUseCase $createAplicacion;
    public readonly UpdateAplicacionUseCase $updateAplicacion;
    public readonly DeleteAplicacionUseCase $deleteAplicacion;
    public readonly GetAplicacionByIdUseCase $getAplicacionById;
    public readonly GetAllAplicacionesUseCase $getAllAplicaciones;
    public readonly TokenVerifierPort $tokenVerifier;
    public readonly GetUserByIdPort $userLookup;

    public function __construct(PDO $pdo, JwtSettings $jwt, int $bcryptCost = 10)
    {
        // Adaptadores de salida
        $users = new PdoUserRepository($pdo, new UserPersistenceMapper());
        $aplicaciones = new PdoAplicacionRepository($pdo, new AplicacionPersistenceMapper());
        $hasher = new BcryptPasswordHasher($bcryptCost);
        $tokens = new JwtTokenService($jwt);

        // Mappers de la capa de aplicacion
        $userMapper = new UserMapper();
        $aplicacionMapper = new AplicacionMapper();

        // Casos de uso
        $this->login = new LoginService($users, $hasher, $tokens, $userMapper);
        $this->createUser = new CreateUserService($users, $users, $hasher, $userMapper);
        $this->updateUser = new UpdateUserService($users, $users, $users, $hasher, $userMapper);
        $this->deleteUser = new DeleteUserService($users, $users);
        $this->getUserById = new GetUserByIdService($users, $userMapper);
        $this->getAllUsers = new GetAllUsersService($users, $userMapper);

        $this->createAplicacion = new CreateAplicacionService($aplicaciones, $aplicaciones, $aplicacionMapper);
        $this->updateAplicacion = new UpdateAplicacionService(
            $aplicaciones,
            $aplicaciones,
            $aplicaciones,
            $aplicacionMapper,
        );
        $this->deleteAplicacion = new DeleteAplicacionService($aplicaciones, $aplicaciones);
        $this->getAplicacionById = new GetAplicacionByIdService($aplicaciones, $aplicacionMapper);
        $this->getAllAplicaciones = new GetAllAplicacionesService($aplicaciones, $aplicacionMapper);

        // Para el middleware JWT
        $this->tokenVerifier = $tokens;
        $this->userLookup = $users;
    }
}
