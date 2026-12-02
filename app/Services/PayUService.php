<?php
namespace App\Services;

class PayUService
{
    /**
     * Generate SHA-512 payment request hash.
     */
    public function generatePaymentHash(array $params): string
    {
        $key  = config('services.payu.key');
        $salt = config('services.payu.salt');

        $hashString = implode('|', [
            $key,
            $params['txnid'],
            $params['amount'],
            $params['productinfo'],
            $params['firstname'],
            $params['email'],
            $params['udf1'] ?? '',
            $params['udf2'] ?? '',
            $params['udf3'] ?? '',
            $params['udf4'] ?? '',
            $params['udf5'] ?? '',
            '',
            '',
            '',
            '',
            '',
            $salt,
        ]);

        return strtolower(hash('sha512', $hashString));
    }

/**
 * Verify PayU payment response hash.
 */
    public function verifyResponseHash(array $response): bool
    {
        $salt = config('services.payu.salt');

        if (empty($salt) || empty($response['hash'])) {
            return false;
        }

        $hashParts = [
            $salt,
            $response['status'] ?? '',
            '',
            '',
            '',
            '',
            '',
            $response['udf5'] ?? '',
            $response['udf4'] ?? '',
            $response['udf3'] ?? '',
            $response['udf2'] ?? '',
            $response['udf1'] ?? '',
            $response['email'] ?? '',
            $response['firstname'] ?? '',
            $response['productinfo'] ?? '',
            $response['amount'] ?? '',
            $response['txnid'] ?? '',
            $response['key'] ?? '',
        ];

        // PayU uses a different formula when additional charges are present.
        if (isset($response['additionalCharges'])) {
            array_unshift(
                $hashParts,
                $response['additionalCharges']
            );
        }

        $calculatedHash = strtolower(
            hash('sha512', implode('|', $hashParts))
        );

        return hash_equals(
            $calculatedHash,
            strtolower((string) $response['hash'])
        );
    }

}
