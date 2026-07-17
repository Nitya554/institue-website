#include <stdio.h>

int max(int a, int b)
{
    return (a > b) ? a : b;
}

int main()
{
    int n, W, i, w;
    int weight[10], value[10];
    int dp[10][10];

    printf("Enter number of items: ");
    scanf("%d", &n);

    printf("Enter weight of items:\n");
    for (i = 1; i <= n; i++)
        scanf("%d", &weight[i]);

    printf("Enter value of items:\n");
    for (i = 1; i <= n; i++)
        scanf("%d", &value[i]);

    printf("Enter capacity of knapsack: ");
    scanf("%d", &W);

    for (i = 0; i <= n; i++)
    {
        for (w = 0; w <= W; w++)
        {
            if (i == 0 || w == 0)
                dp[i][w] = 0;
            else if (weight[i] <= w)
                dp[i][w] = max(value[i] + dp[i - 1][w - weight[i]],
                               dp[i - 1][w]);
            else
                dp[i][w] = dp[i - 1][w];
        }
    }

    printf("\nMaximum profit = %d", dp[n][W]);

    return 0;
}
