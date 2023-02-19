<?php



namespace HiroTeam\HiroCore\libs\muqsit\simplepackethandler\interceptor;

use Closure;

interface IPacketInterceptor {

	/**
	 * @param Closure $handler
	 * @return IPacketInterceptor
	 */
	public function interceptIncoming(Closure $handler): IPacketInterceptor;

	/**
	 * @param Closure $handler
	 * @return IPacketInterceptor
	 */
	public function interceptOutgoing(Closure $handler): IPacketInterceptor;
}