<?php

namespace ShopifyConnector\exceptions;


/**
 * A 401 that token renewal could not fix. Extends ApiException so existing
 * catch blocks still handle it; `token_renewal` in the data says why.
 */
class ApiAuthException extends ApiException {

	/** Renewal was attempted but no new token came back */
	const RENEWAL_FAILED = 'failed';

	/** A renewed token was sent and Shopify still returned 401 */
	const RENEWED_TOKEN_REJECTED = 'rejected';

}
