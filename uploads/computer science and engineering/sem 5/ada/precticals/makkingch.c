#include <stdio.h>
#include <limits.h>

int min(int a, int b)
{
    return (a < b) ? a : b;
}

int main()
{
    int coins[10], n, amount, i, j;
    int dp[100];

    printf("Enter number of coin types: ");
    scanf("%d", &n);

    printf("Enter coin denominations:\n");
    for (i = 0; i < n; i++)
        scanf("%d", &coins[i]);

    printf("Enter amount to make change: ");
    scanf("%d", &amount);

    dp[0] = 0;

    for (i = 1; i <= amount; i++)
        dp[i] = INT_MAX;

    for (i = 1; i <= amount; i++)
    {
        for (j = 0; j < n; j++)
        {
            if (coins[j] <= i && dp[i - coins[j]] != INT_MAX)
            {
                dp[i] = min(dp[i], dp[i - coins[j]] + 1);
            }
        }
    }

    if (dp[amount] == INT_MAX)
        printf("\nChange not possible");
    else
        printf("\nMinimum number of coins required = %d", dp[amount]);

    return 0;
}
