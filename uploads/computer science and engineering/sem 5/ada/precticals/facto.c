#include <stdio.h>

long long recursiveFactorial(int n)
{
    if (n == 0)
        return 1;
    else
        return n * recursiveFactorial(n - 1);
}

int main()
{
    int n, i;
    long long factIterative = 1, factRecursive;

    printf("Enter a number: ");
    scanf("%d", &n);

    /* Iterative Method */
    for (i = 1; i <= n; i++)
    {
        factIterative = factIterative * i;
    }

    /* Recursive Method */
    factRecursive = recursiveFactorial(n);

    printf("\nFactorial using Iterative method  = %lld", factIterative);
    printf("\nFactorial using Recursive method  = %lld", factRecursive);

    return 0;
}
