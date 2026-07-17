#include <stdio.h>
#include <limits.h>

void printParenthesis(int i, int j, int s[10][10])
{
    if (i == j)
    {
        printf("A%d", i);
        return;
    }

    printf("(");
    printParenthesis(i, s[i][j], s);
    printParenthesis(s[i][j] + 1, j, s);
    printf(")");
}

int main()
{
    int n, i, j, k, L;
    int p[10];
    int m[10][10], s[10][10];

    printf("Enter number of matrices: ");
    scanf("%d", &n);

    printf("Enter dimensions array:\n");

    for (i = 0; i <= n; i++)
        scanf("%d", &p[i]);

    for (i = 1; i <= n; i++)
        m[i][i] = 0;

    for (L = 2; L <= n; L++)
    {
        for (i = 1; i <= n - L + 1; i++)
        {
            j = i + L - 1;
            m[i][j] = INT_MAX;

            for (k = i; k < j; k++)
            {
                int cost = m[i][k] + m[k + 1][j]
                           + p[i - 1] * p[k] * p[j];

                if (cost < m[i][j])
                {
                    m[i][j] = cost;
                    s[i][j] = k;  
                }
            }
        }
    }

    printf("\nMinimum number of multiplications = %d", m[1][n]);

    printf("\nOptimal Parenthesization = ");
    printParenthesis(1, n, s);

    return 0;
}
