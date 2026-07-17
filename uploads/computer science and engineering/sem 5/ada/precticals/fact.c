include<stdio.h>
int main()
{
	int num,i;
	int factorial=1;
	printf("enter a positivr integer: ");
	scanf("%d",&num);
	if (num<0){
		printf("factorial is not defind for negative number");
	}
	else
	{
		for(i=1;i<=num;++i)
		{
			factorial*=i;
			
		}
		printf("factorail of %d=%d",num,factorial);
	}
	return 0;
}

