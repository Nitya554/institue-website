//PRACTICAL-18,Implement making change problem using dp.
//230450131006,Bhagat Mehjabin
#include<stdio.h>
#include<conio.h>

int main(){
    int coins[10],amount,t1,t2,i,j,n,m;
	int c[10][100];
	printf("enter the number of  coins :");
	scanf("%d",&n);
	printf("enter coin values:");
	for(i=0;i<n;i++){
		scanf("%d",&coins[i]);
	}
	printf("enter the amount:");
	scanf("%d",&m);
	for(i=0;i<n;i++)
	{
		for(j=0;j<=m;j++)
		{
			c[0][j]=j;
		}
		
	}

    for(i=1;i<n;i++) {
        for(j=0;j<=m;j++) {
            if(j >= coins[i]) {
                t1 = c[i-1][j];
                t2 = 1 + c[i][j - coins[i]];
                if(t1 > t2)
                    c[i][j] = t2;
                else
                    c[i][j] = t1;
            	} else {
                // just copy from previous row
                c[i][j] = c[i-1][j];
            }
        }
    }
    for(i=0;i<n;i++) {
        for(j=0;j<=m;j++) {
            printf("%3d",c[i][j]);
        }
        printf("\n");
    }
    printf("\nMinimum coins needed = %d\n", c[n-1][m]);

    return 0;
}

