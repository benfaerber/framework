<?php

namespace Illuminate\Tests\Auth;

use Illuminate\Container\Container;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Foundation\Auth\User;
use Mockery;
use PHPUnit\Framework\TestCase;

class AuthenticatableTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        Container::setInstance(null);
    }

    public function testItReturnsSameRememberTokenForString()
    {
        $user = new User;
        $user->setRememberToken('sample_token');
        $this->assertSame('sample_token', $user->getRememberToken());
    }

    public function testItReturnsStringAsRememberTokenWhenItWasSetToTrue()
    {
        $user = new User;
        $user->setRememberToken(true);
        $this->assertSame('1', $user->getRememberToken());
    }

    public function testItReturnsNullWhenRememberTokenNameWasSetToEmpty()
    {
        $user = new class extends User
        {
            public function getRememberTokenName()
            {
                return '';
            }
        };
        $user->setRememberToken(true);
        $this->assertNull($user->getRememberToken());
    }

    public function testGetCurrentReturnsAuthenticatedUser()
    {
        $user = new User;
        $user->id = 1;

        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturn($user);

        $auth = Mockery::mock(AuthFactory::class);
        $auth->shouldReceive('guard')->with(null)->once()->andReturn($guard);

        $container = new Container;
        $container->instance('auth', $auth);
        Container::setInstance($container);

        $result = User::getCurrent();

        $this->assertSame($user, $result);
    }

    public function testGetCurrentReturnsAuthenticatedUserFromSpecificGuard()
    {
        $user = new User;
        $user->id = 2;

        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturn($user);

        $auth = Mockery::mock(AuthFactory::class);
        $auth->shouldReceive('guard')->with('admin')->once()->andReturn($guard);

        $container = new Container;
        $container->instance('auth', $auth);
        Container::setInstance($container);

        $result = User::getCurrent('admin');

        $this->assertSame($user, $result);
    }

    public function testGetCurrentReturnsNullWhenNoUserIsAuthenticated()
    {
        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturn(null);

        $auth = Mockery::mock(AuthFactory::class);
        $auth->shouldReceive('guard')->with(null)->once()->andReturn($guard);

        $container = new Container;
        $container->instance('auth', $auth);
        Container::setInstance($container);

        $result = User::getCurrent();

        $this->assertNull($result);
    }
}
