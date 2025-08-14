<?php

declare(strict_types=1);

require_once (dirname(__DIR__) . '/vendor/autoload.php');

use DScho\Specifications\Specification;

enum UserRole
{
    case DEVELOPER;
    case TEAM_LEAD;
    case CEO;
}

final readonly class User
{
    /**
     * @param bool $isDeactivated
     * @param array<UserRole> $roles
     */
    public function __construct(
        public bool $isDeactivated,
        private array $roles,
    ) {
    }

    public function hasRole(UserRole $role): bool
    {
        return in_array($role, $this->roles, true);
    }
}

/* ---------------------------------------------------------------------- */

enum Env
{
    case STAGING;
    case PRODUCTION;
}

final readonly class Deployment
{
    public function __construct(
        public Env $env,
        public bool $isHotfix,
    ) {}
}

final readonly class DeploymentRequest
{
    public function __construct(
        public User $actor,
        public Deployment $deployment,
    ) {}
}

/* ---------------------------------------------------------------------- */

/** @extends Specification<DeploymentRequest> */
final readonly class ActorIsActive extends Specification
{
    public function isSatisfiedBy(mixed $candidate): bool
    {
        return !$candidate->actor->isDeactivated;
    }
}

/** @extends Specification<DeploymentRequest> */
final readonly class ActorIsLeadership extends Specification
{
    public function isSatisfiedBy(mixed $candidate): bool
    {
        return $candidate->actor->hasRole(UserRole::TEAM_LEAD) || $candidate->actor->hasRole(UserRole::CEO);
    }
}

/** @extends Specification<DeploymentRequest> */
final readonly class ActorIsCeo extends Specification
{
    public function isSatisfiedBy(mixed $candidate): bool
    {
        return $candidate->actor->hasRole(UserRole::CEO);
    }
}

/** @extends Specification<DeploymentRequest> */
final readonly class IsProdEnv extends Specification
{
    public function isSatisfiedBy(mixed $candidate): bool
    {
        return $candidate->deployment->env === Env::PRODUCTION;
    }
}

/** @extends Specification<DeploymentRequest> */
final readonly class IsHotfix extends Specification
{
    public function isSatisfiedBy(mixed $candidate): bool
    {
        return $candidate->deployment->isHotfix;
    }
}

/* ---------------------------------------------------------------------- */

$leadership    = new ActorIsLeadership;
$active        = new ActorIsActive;
$ceo           = new ActorIsCeo;
$isProd        = new IsProdEnv;
$isHotfix      = new IsHotfix;

$canDeployStaging = $leadership->and($active)->and($isProd->not());
$canDeployProd    = $ceo->and($active)->and($isProd);
$canHotfixProd    = $leadership->and($active)->and($isProd)->and($isHotfix);

/* ---------------------------------------------------------------------- */

$leadButNotCeo = new User(false, [UserRole::TEAM_LEAD]);
$request1 = new DeploymentRequest(
    actor: $leadButNotCeo,
    deployment: new Deployment(env: Env::STAGING, isHotfix: false),
);
$request2 = new DeploymentRequest(
    actor: $leadButNotCeo,
    deployment: new Deployment(env: Env::PRODUCTION, isHotfix: true)
);

echo 'Lead but not CEO can deploy to staging: ' . var_export($canDeployStaging->isSatisfiedBy($request1), true) . "." . PHP_EOL; // "Lead but not CEO can deploy to staging: true."
echo 'Lead but not CEO can deploy to prod: ' . var_export($canDeployProd->isSatisfiedBy($request2), true) . "." . PHP_EOL; // "Lead but not CEO can deploy to prod: false."
echo 'Lead but not CEO can hotfix prod: ' . var_export($canHotfixProd->isSatisfiedBy($request2), true) . "." . PHP_EOL; // "Lead but not CEO can hotfix prod: true."