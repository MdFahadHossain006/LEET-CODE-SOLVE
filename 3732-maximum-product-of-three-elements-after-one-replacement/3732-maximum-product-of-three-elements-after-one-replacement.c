#include <stdlib.h>

long long maxProduct(int* nums, int numsSize) {
    long long m1 = 0; // Largest |nums[i]|
    long long m2 = 0; // Second largest |nums[i]|

    for (int i = 0; i < numsSize; i++) {
        long long val = llabs((long long)nums[i]);
        if (val >= m1) {
            m2 = m1;
            m1 = val;
        } else if (val > m2) {
            m2 = val;
        }
    }

    return m1 * m2 * 100000LL;
}